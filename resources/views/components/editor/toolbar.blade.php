@props([
 'floating' => false,
 'fullscreen' => true,
 'sourceMode' => true,
])

<div @if($floating) class="fet-floating-toolbar" @else class="fet-toolbar" @endif
 @if(!$floating) data-fet-group="main" @endif
 role="toolbar"
 aria-label="Formatting toolbar"
 @if(!$floating) x-data="{ openDropdown: null }" @endif>

 @if(!$floating)
 {{-- ── Block Format ────────────────────────── --}}
 <div class="fet-toolbar-group" data-fet-group="block">
 <select class="fet-toolbar-select" data-fet-command="heading"
 aria-label="Heading level"
 title="Heading level">
 <option value="p">Paragraph</option>
 <option value="h1">Heading 1</option>
 <option value="h2">Heading 2</option>
 <option value="h3">Heading 3</option>
 <option value="h4">Heading 4</option>
 <option value="h5">Heading 5</option>
 <option value="h6">Heading 6</option>
 </select>
 </div>
 @endif

 {{-- ── Text Formatting ─────────────────────── --}}
 <div class="fet-toolbar-group" data-fet-group="text">
 <button type="button" class="fet-toolbar-btn" data-fet-command="bold"
 aria-label="Bold (Ctrl+B)" title="Bold (Ctrl+B)">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h8a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/><path d="M6 12h9a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/></svg>
 </button>
 <button type="button" class="fet-toolbar-btn" data-fet-command="italic"
 aria-label="Italic (Ctrl+I)" title="Italic (Ctrl+I)">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="4" x2="10" y2="4"/><line x1="14" y1="20" x2="5" y2="20"/><line x1="15" y1="4" x2="9" y2="20"/></svg>
 </button>
 <button type="button" class="fet-toolbar-btn" data-fet-command="underline"
 aria-label="Underline (Ctrl+U)" title="Underline (Ctrl+U)">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3v7a6 6 0 0 0 6 6 6 6 0 0 0 6-6V3"/><line x1="4" y1="21" x2="20" y2="21"/></svg>
 </button>
 <button type="button" class="fet-toolbar-btn" data-fet-command="strike"
 aria-label="Strikethrough" title="Strikethrough">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><path d="M17.5 6.5A4.5 4.5 0 0 0 9 9"/><path d="M6.5 17.5A4.5 4.5 0 0 0 15 15"/></svg>
 </button>
 <button type="button" class="fet-toolbar-btn" data-fet-command="code"
 aria-label="Inline Code" title="Inline Code">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
 </button>
 </div>

 {{-- ── Insert Group ────────────────────────── --}}
 <div class="fet-toolbar-group" data-fet-group="insert">
 <button type="button" class="fet-toolbar-btn" data-fet-command="link"
 aria-label="Insert Link (Ctrl+K)" title="Insert Link (Ctrl+K)">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
 </button>
 <button type="button" class="fet-toolbar-btn" data-fet-command="table"
 aria-label="Insert Table" title="Insert Table">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h18v18H3z"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="3" y1="15" x2="21" y2="15"/><line x1="9" y1="3" x2="9" y2="21"/><line x1="15" y1="3" x2="15" y2="21"/></svg>
 </button>
 </div>

 {{-- ── List Group ───────────────────────────── --}}
 <div class="fet-toolbar-group" data-fet-group="lists">
 <button type="button" class="fet-toolbar-btn" data-fet-command="bulletList"
 aria-label="Bullet List" title="Bullet List">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="4" cy="6" r="1"/><circle cx="4" cy="12" r="1"/><circle cx="4" cy="18" r="1"/></svg>
 </button>
 <button type="button" class="fet-toolbar-btn" data-fet-command="orderedList"
 aria-label="Numbered List" title="Numbered List">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="10" y1="6" x2="21" y2="6"/><line x1="10" y1="12" x2="21" y2="12"/><line x1="10" y1="18" x2="21" y2="18"/><text x="2" y="8" font-size="9" font-weight="bold" fill="currentColor">1</text><text x="2" y="14" font-size="9" font-weight="bold" fill="currentColor">2</text><text x="2" y="20" font-size="9" font-weight="bold" fill="currentColor">3</text></svg>
 </button>
 <button type="button" class="fet-toolbar-btn" data-fet-command="checklist"
 aria-label="Checklist" title="Checklist">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
 </button>
 </div>

 {{-- ── Block Group ──────────────────────────── --}}
 <div class="fet-toolbar-group" data-fet-group="blocks">
 <button type="button" class="fet-toolbar-btn" data-fet-command="blockquote"
 aria-label="Blockquote" title="Blockquote">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V21z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg>
 </button>
 <button type="button" class="fet-toolbar-btn" data-fet-command="callout"
 aria-label="Callout" title="Callout">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16v-4"/><path d="M12 8h.01"/><circle cx="12" cy="12" r="10"/></svg>
 </button>
 <button type="button" class="fet-toolbar-btn" data-fet-command="codeBlock"
 aria-label="Code Block" title="Code Block">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
 </button>
 <button type="button" class="fet-toolbar-btn" data-fet-command="horizontalRule"
 aria-label="Horizontal Rule" title="Horizontal Rule">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/></svg>
 </button>
 </div>

 {{-- ── Notice Group ─────────────────────────── --}}
 <div class="fet-toolbar-group" data-fet-group="notice">
 <button type="button" class="fet-toolbar-btn" data-fet-command="notice"
 aria-label="Insert Notice" title="Insert Notice">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
 </button>
 </div>

 {{-- ── Alignment Group ──────────────────────── --}}
 <div class="fet-toolbar-group" data-fet-group="align">
 <button type="button" class="fet-toolbar-btn" data-fet-command="alignLeft"
 aria-label="Align Left" title="Align Left">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="15" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="15" y2="18"/></svg>
 </button>
 <button type="button" class="fet-toolbar-btn" data-fet-command="alignCenter"
 aria-label="Align Center" title="Align Center">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="6" x2="19" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="5" y1="18" x2="19" y2="18"/></svg>
 </button>
 <button type="button" class="fet-toolbar-btn" data-fet-command="alignRight"
 aria-label="Align Right" title="Align Right">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="9" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="9" y1="18" x2="21" y2="18"/></svg>
 </button>
 <button type="button" class="fet-toolbar-btn" data-fet-command="alignJustify"
 aria-label="Justify" title="Justify">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
 </button>
 </div>

 {{-- ── History Group ────────────────────────── --}}
 <div class="fet-toolbar-group" data-fet-group="history">
 <button type="button" class="fet-toolbar-btn" data-fet-command="undo"
 aria-label="Undo (Ctrl+Z)" title="Undo (Ctrl+Z)">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
 </button>
 <button type="button" class="fet-toolbar-btn" data-fet-command="redo"
 aria-label="Redo (Ctrl+Shift+Z)" title="Redo (Ctrl+Shift+Z)">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
 </button>
 </div>

 @if($fullscreen || $sourceMode)
 <div class="fet-toolbar-group" data-fet-group="view">
 @if($sourceMode)
 <button type="button" class="fet-toolbar-btn" data-fet-command="sourceMode"
 aria-label="Source Mode (Ctrl+/)" title="Source Mode (Ctrl+/)">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
 </button>
 @endif
 @if($fullscreen)
 <button type="button" class="fet-toolbar-btn" data-fet-command="fullscreen"
 aria-label="Toggle Fullscreen" title="Toggle Fullscreen">
 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"/></svg>
 </button>
 @endif
 </div>
 @endif
</div>
