<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ContentStatus;
use App\Enums\EventStatus;
use App\Enums\TestimonialStatus;
use App\Models\ActivityLog;
use App\Models\BlogTagRelation;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ActivityLogService
{
    protected const SENSITIVE_FIELDS = [
        'password',
        'password_confirmation',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
        'current_password',
        'secret',
    ];

    protected const EXCLUDED_MODELS = [
        ActivityLog::class,
        BlogTagRelation::class,
        Setting::class,
    ];

    public function __construct(
        protected ?Request $request = null
    ) {}

    public function log(
        string $action,
        string $module,
        ?int $moduleId = null,
        string $description = '',
        ?array $oldValues = null,
        ?array $newValues = null,
    ): ActivityLog {
        return ActivityLog::create([
            'user_id' => $this->resolveUserId(),
            'action' => $action,
            'module' => $module,
            'module_id' => $moduleId,
            'description' => $description,
            'old_values' => $oldValues ? $this->filterSensitive($oldValues) : null,
            'new_values' => $newValues ? $this->filterSensitive($newValues) : null,
            'ip_address' => $this->resolveIp(),
            'user_agent' => $this->resolveUserAgent(),
        ]);
    }

    public function logCreate(Model $model): ?ActivityLog
    {
        if ($this->shouldSkip($model)) {
            return null;
        }

        $module = $this->getModuleName($model);
        $identifier = $this->getIdentifier($model);

        return $this->log(
            'create',
            $module,
            (int) $model->getKey(),
            "Created {$module}: {$identifier}",
            null,
            $this->getFillableValues($model),
        );
    }

    public function logUpdate(Model $model): ?ActivityLog
    {
        if ($this->shouldSkip($model)) {
            return null;
        }

        $module = $this->getModuleName($model);
        $identifier = $this->getIdentifier($model);
        $changed = $this->getChangedValues($model);

        if (empty($changed)) {
            return null;
        }

        $this->handlePublishArchiveAction($model, $module, $identifier, $changed);

        return $this->log(
            'update',
            $module,
            (int) $model->getKey(),
            "Updated {$module}: {$identifier}",
            Arr::only($model->getOriginal(), array_keys($changed)),
            $changed,
        );
    }

    public function logDelete(Model $model): ?ActivityLog
    {
        if ($this->shouldSkip($model)) {
            return null;
        }

        $module = $this->getModuleName($model);
        $identifier = $this->getIdentifier($model);

        return $this->log(
            'delete',
            $module,
            (int) $model->getKey(),
            "Deleted {$module}: {$identifier}",
            $this->getFillableValues($model),
            null,
        );
    }

    public function logRestore(Model $model): ?ActivityLog
    {
        if ($this->shouldSkip($model)) {
            return null;
        }

        $module = $this->getModuleName($model);
        $identifier = $this->getIdentifier($model);

        return $this->log(
            'restore',
            $module,
            (int) $model->getKey(),
            "Restored {$module}: {$identifier}",
            null,
            $this->getFillableValues($model),
        );
    }

    public function logPublish(Model $model): ?ActivityLog
    {
        if ($this->shouldSkip($model)) {
            return null;
        }

        $module = $this->getModuleName($model);
        $identifier = $this->getIdentifier($model);

        return $this->log(
            'publish',
            $module,
            (int) $model->getKey(),
            "Published {$module}: {$identifier}",
            null,
            ['status' => $model->status, 'published_at' => $model->published_at],
        );
    }

    public function logArchive(Model $model): ?ActivityLog
    {
        if ($this->shouldSkip($model)) {
            return null;
        }

        $module = $this->getModuleName($model);
        $identifier = $this->getIdentifier($model);

        return $this->log(
            'archive',
            $module,
            (int) $model->getKey(),
            "Archived {$module}: {$identifier}",
            null,
            ['status' => $model->status],
        );
    }

    public function logLogin(int $userId, string $email): ?ActivityLog
    {
        return $this->log(
            'login',
            'Auth',
            $userId,
            "User logged in: {$email}",
        );
    }

    public function logLogout(int $userId, string $email): ?ActivityLog
    {
        return $this->log(
            'logout',
            'Auth',
            $userId,
            "User logged out: {$email}",
        );
    }

    public function logSettingsUpdate(array $changed): ?ActivityLog
    {
        return $this->log(
            'settings-update',
            'Settings',
            null,
            'Settings updated',
            $changed['old'] ?? null,
            $changed['new'] ?? null,
        );
    }

    public function logMediaUpload(Model $media): ?ActivityLog
    {
        return $this->log(
            'media-upload',
            'Media',
            (int) $media->getKey(),
            "Uploaded media: {$media->original_name}",
            null,
            $this->getFillableValues($media),
        );
    }

    public function logMediaDelete(Model $media): ?ActivityLog
    {
        return $this->log(
            'media-delete',
            'Media',
            (int) $media->getKey(),
            "Deleted media: {$media->original_name}",
            $this->getFillableValues($media),
            null,
        );
    }

    public function logLoginAs(int $adminId, int $targetUserId, string $targetEmail): ?ActivityLog
    {
        return $this->log(
            'login-as',
            'Auth',
            $targetUserId,
            "Admin impersonated user: {$targetEmail}",
        );
    }

    public function getModuleName(Model $model): string
    {
        $reflection = new \ReflectionClass($model);
        $shortName = $reflection->getShortName();

        return match ($shortName) {
            'FetNews' => 'FET News',
            'GalleryAlbum' => 'Gallery Album',
            'GalleryImage' => 'Gallery Image',
            'BlogCategory' => 'Blog Category',
            'BlogTag' => 'Blog Tag',
            'BlogTagRelation' => 'Blog Tag Relation',
            'PenArticle' => 'Pen Article',
            'PenCategory' => 'Pen Category',
            'BookCategory' => 'Book Category',
            'ResourceCategory' => 'Resource Category',
            'ContactMessage' => 'Contact Message',
            'NewsletterSubscriber' => 'Newsletter Subscriber',
            'EventGallery' => 'Event Gallery',
            'Faq' => 'FAQ',
            default => preg_replace('/([a-z])([A-Z])/', '$1 $2', $shortName),
        };
    }

    public function getIdentifier(Model $model): string
    {
        $candidates = ['title', 'name', 'question', 'subject', 'email', 'heading', 'full_name'];

        foreach ($candidates as $field) {
            if (isset($model->{$field}) && is_string($model->{$field}) && $model->{$field} !== '') {
                $value = $model->{$field};

                return mb_strlen($value) > 100 ? mb_substr($value, 0, 97).'...' : $value;
            }
        }

        return '#'.$model->getKey();
    }

    protected function shouldSkip(Model $model): bool
    {
        foreach (static::EXCLUDED_MODELS as $class) {
            if ($model instanceof $class) {
                return true;
            }
        }

        return false;
    }

    protected function getFillableValues(Model $model): array
    {
        $fillable = $model->getFillable();

        if (empty($fillable)) {
            return $model->toArray();
        }

        return $model->only($fillable);
    }

    protected function getChangedValues(Model $model): array
    {
        $changes = $model->getChanges();
        $fillable = $model->getFillable();

        if (! empty($fillable)) {
            return Arr::only($changes, $fillable);
        }

        return $changes;
    }

    protected function filterSensitive(array $values): array
    {
        return Arr::except($values, static::SENSITIVE_FIELDS);
    }

    protected function handlePublishArchiveAction(
        Model $model,
        string $module,
        string $identifier,
        array &$changed,
    ): void {
        if (! $model->wasChanged('status')) {
            return;
        }

        $originalStatus = $model->getOriginal('status');
        $newStatus = $model->status;

        $publishedValues = [
            ContentStatus::Published->value,
            EventStatus::Published->value,
            TestimonialStatus::Published->value,
        ];

        $archivedValues = [
            ContentStatus::Archived->value,
        ];

        if (in_array($newStatus, $publishedValues, true) && ! in_array($originalStatus, $publishedValues, true)) {
            $this->log('publish', $module, (int) $model->getKey(), "Published {$module}: {$identifier}");
        } elseif (in_array($newStatus, $archivedValues, true)) {
            $this->log('archive', $module, (int) $model->getKey(), "Archived {$module}: {$identifier}");
        }
    }

    protected function resolveUserId(): ?int
    {
        if ($this->request && $this->request->user()) {
            return (int) $this->request->user()->getKey();
        }

        if (auth()->check()) {
            return (int) auth()->id();
        }

        return null;
    }

    protected function resolveIp(): ?string
    {
        return $this->request?->ip() ?? request()->ip();
    }

    protected function resolveUserAgent(): ?string
    {
        $ua = $this->request?->userAgent() ?? request()->userAgent();

        return is_string($ua) ? $ua : null;
    }
}
