<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogLike;
use App\Models\BlogTag;
use App\Models\Book;
use App\Models\BookCategory;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\Faq;
use App\Models\FetNews;
use App\Models\FetVideoNews;
use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\Partner;
use App\Models\PenArticle;
use App\Models\PenCategory;
use App\Models\PenFeedComment;
use App\Models\PenFeedLike;
use App\Models\PenFeedPost;
use App\Models\Program;
use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Models\User;
use App\Policies\ActivityLogPolicy;
use App\Policies\BlogCategoryPolicy;
use App\Policies\BlogCommentPolicy;
use App\Policies\BlogLikePolicy;
use App\Policies\BlogPolicy;
use App\Policies\BlogTagPolicy;
use App\Policies\BookCategoryPolicy;
use App\Policies\BookPolicy;
use App\Policies\ContactMessagePolicy;
use App\Policies\EventPolicy;
use App\Policies\FaqPolicy;
use App\Policies\FetNewsPolicy;
use App\Policies\FetVideoNewsPolicy;
use App\Policies\GalleryAlbumPolicy;
use App\Policies\GalleryImagePolicy;
use App\Policies\NewsletterSubscriberPolicy;
use App\Policies\PagePolicy;
use App\Policies\PartnerPolicy;
use App\Policies\PenArticlePolicy;
use App\Policies\PenCategoryPolicy;
use App\Policies\PenFeedCommentPolicy;
use App\Policies\PenFeedLikePolicy;
use App\Policies\PenFeedPostPolicy;
use App\Policies\ProgramPolicy;
use App\Policies\ResourceCategoryPolicy;
use App\Policies\ResourcePolicy;
use App\Policies\SliderPolicy;
use App\Policies\TestimonialPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        ActivityLog::class => ActivityLogPolicy::class,
        Blog::class => BlogPolicy::class,
        BlogCategory::class => BlogCategoryPolicy::class,
        BlogComment::class => BlogCommentPolicy::class,
        BlogLike::class => BlogLikePolicy::class,
        BlogTag::class => BlogTagPolicy::class,
        Book::class => BookPolicy::class,
        BookCategory::class => BookCategoryPolicy::class,
        ContactMessage::class => ContactMessagePolicy::class,
        Event::class => EventPolicy::class,
        Faq::class => FaqPolicy::class,
        FetNews::class => FetNewsPolicy::class,
        GalleryAlbum::class => GalleryAlbumPolicy::class,
        GalleryImage::class => GalleryImagePolicy::class,
        NewsletterSubscriber::class => NewsletterSubscriberPolicy::class,
        Page::class => PagePolicy::class,
        Partner::class => PartnerPolicy::class,
        PenArticle::class => PenArticlePolicy::class,
        PenCategory::class => PenCategoryPolicy::class,
        PenFeedComment::class => PenFeedCommentPolicy::class,
        PenFeedLike::class => PenFeedLikePolicy::class,
        PenFeedPost::class => PenFeedPostPolicy::class,
        Program::class => ProgramPolicy::class,
        Resource::class => ResourcePolicy::class,
        ResourceCategory::class => ResourceCategoryPolicy::class,
        Testimonial::class => TestimonialPolicy::class,
        User::class => UserPolicy::class,
        FetVideoNews::class => FetVideoNewsPolicy::class,
        Slider::class => SliderPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::before(function ($user) {
            return $user->isAdmin() ? true : null;
        });
    }
}
