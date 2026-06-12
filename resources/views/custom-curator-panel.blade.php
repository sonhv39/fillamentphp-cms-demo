<div
    x-data="{
        handleItemClick: function (mediaId = null, event) {
            if (! mediaId) return;

            if ($wire.isMultiple && event && event.{{ config('curator.multi_select_key') }}) {
                if (this.isSelected(mediaId)) {
                    let toRemove = Object.values($wire.selected).find(obj => obj.id == mediaId)
                    $wire.removeFromSelection(toRemove.id);
                    return;
                }

                $wire.addToSelection(mediaId);

                return;
            }

            if ($wire.selected.length === 1 && $wire.selected[0].id != mediaId) {
                $wire.removeFromSelection($wire.selected[0].id);
                $wire.addToSelection(mediaId);
                return;
            }

            if ($wire.selected.length === 1 && $wire.selected[0].id == mediaId) {
                $wire.removeFromSelection($wire.selected[0].id);
                return;
            }

            $wire.addToSelection(mediaId);
        },
        isSelected: function (mediaId = null) {
            if ($wire.selected.length === 0) return false;

            return Object.values($wire.selected).find(obj => obj.id == mediaId) !== undefined;
        },
    }"
    class="curator-panel h-full absolute inset-0 flex flex-col"
>
    <style>
        .custom-list-container {
            display: flex;
            flex-direction: column;
            width: 100%;
            background-color: rgb(255, 255, 255);
            border: 1px solid rgb(229, 231, 235);
            border-radius: 0.375rem;
            overflow: hidden;
        }
        .dark .custom-list-container {
            background-color: rgb(17, 24, 39);
            border-color: rgb(31, 41, 55);
        }
        .custom-list-header {
            display: flex;
            align-items: center;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            color: rgb(107, 114, 128);
            background-color: rgb(249, 250, 251);
            padding: 0.5rem 0.75rem;
            border-bottom: 1px solid rgb(229, 231, 235);
        }
        .dark .custom-list-header {
            color: rgb(156, 163, 175);
            background-color: rgba(31, 41, 55, 0.5);
            border-bottom-color: rgb(55, 65, 81);
        }
        .custom-list-row {
            display: flex;
            align-items: center;
            font-size: 0.875rem;
            padding: 0.625rem 0.75rem;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            border-bottom: 1px solid rgb(229, 231, 235);
            position: relative;
            color: rgb(17, 24, 39);
        }
        .dark .custom-list-row {
            border-bottom-color: rgb(31, 41, 55);
            color: rgb(243, 244, 246);
        }
        .custom-list-row:hover {
            background-color: rgb(243, 244, 246);
        }
        .dark .custom-list-row:hover {
            background-color: rgb(31, 41, 55);
        }
        .custom-list-row.is-selected {
            background-color: rgba(234, 88, 12, 0.08);
            outline: 1px solid rgb(234, 88, 12);
            outline-offset: -1px;
        }
        .dark .custom-list-row.is-selected {
            background-color: rgba(234, 88, 12, 0.15);
        }
        .custom-list-row.is-dimmed {
            opacity: 0.5;
        }
        .custom-list-thumb {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.25rem;
            overflow: hidden;
            background-color: rgb(243, 244, 246);
            border: 1px solid rgb(229, 231, 235);
        }
        .dark .custom-list-thumb {
            background-color: rgb(31, 41, 55);
            border-color: rgb(55, 65, 81);
        }
        .custom-list-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .custom-list-info {
            flex: 1;
            min-width: 0;
            padding-left: 1rem;
            padding-right: 1rem;
        }
        .custom-list-name {
            font-weight: 500;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .custom-list-title {
            font-size: 0.75rem;
            color: rgb(107, 114, 128);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .dark .custom-list-title {
            color: rgb(156, 163, 175);
        }
        .custom-list-dir {
            width: 120px;
            padding: 0 0.5rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .custom-list-dir-badge {
            background-color: rgb(243, 244, 246);
            color: rgb(75, 85, 99);
            border: 1px solid rgb(229, 231, 235);
            padding: 0.125rem 0.375rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
        }
        .dark .custom-list-dir-badge {
            background-color: rgb(31, 41, 55);
            color: rgb(156, 163, 175);
            border-color: rgb(55, 65, 81);
        }
        .custom-list-ext {
            width: 80px;
            padding: 0 0.5rem;
            font-size: 0.75rem;
            color: rgb(75, 85, 99);
            text-transform: uppercase;
        }
        .dark .custom-list-ext {
            color: rgb(156, 163, 175);
        }
        .custom-list-size {
            width: 80px;
            padding: 0 0.5rem;
            font-size: 0.75rem;
            color: rgb(75, 85, 99);
        }
        .dark .custom-list-size {
            color: rgb(156, 163, 175);
        }
        .custom-list-date {
            width: 140px;
            padding: 0 0.5rem;
            font-size: 0.75rem;
            color: rgb(107, 114, 128);
            text-align: right;
            font-family: monospace;
        }
        .dark .custom-list-date {
            color: rgb(156, 163, 175);
        }
    </style>
    <!-- Toolbar -->
    <div class="curator-panel-toolbar px-4 py-2 flex flex-wrap gap-4 items-center justify-between bg-gray-200/70 dark:bg-black/20 dark:text-white">
        <div class="flex items-center gap-2">
            <x-filament::button
                size="xs"
                color="gray"
                x-on:click="$wire.selected = []"
                x-show="$wire.selected.length > 1"
            >
                {{ trans('curator::views.panel.deselect_all') }}
            </x-filament::button>
            @if($currentPage < $lastPage)
            <x-filament::button
                size="xs"
                color="gray"
                wire:click="loadMoreFiles()"
            >
                {{ trans('curator::views.panel.load_more') }}
            </x-filament::button>
            @endif
            @if ($isMultiple)
                @if (config('curator.multi_select_key') === 'metaKey')
                    <p class="text-xs">{{ trans('curator::views.panel.add_multiple_file', ['key' => 'Cmd']) }}</p>
                @else
                    <p class="text-xs">{{ trans('curator::views.panel.add_multiple_file', ['key' => config('curator.multi_select_key')]) }}</p>
                @endif
            @endif
        </div>

        <div class="flex items-center gap-3 ml-auto">
            <!-- Directory Filter Dropdown -->
            <div class="flex items-center gap-1.5">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Thư mục:</span>
                <select
                    wire:model.live="selectedDirectory"
                    class="block text-xs rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 focus:ring-primary-500 focus:border-primary-500 py-1 px-2.5"
                >
                    <option value="all">Tất cả thư mục</option>
                    @foreach ($this->getDirectories() as $dir)
                        <option value="{{ $dir }}">{{ $dir }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Layout View Switcher -->
            <button
                type="button"
                wire:click="toggleLayout"
                class="flex items-center justify-center p-1.5 rounded-md hover:bg-gray-300 dark:hover:bg-gray-700 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white transition"
                title="{{ $layout === 'grid' ? 'Xem dạng danh sách' : 'Xem dạng lưới' }}"
            >
                @if($layout === 'grid')
                    <!-- List Icon -->
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                @else
                    <!-- Grid Icon -->
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                @endif
            </button>

            <!-- Search Field -->
            <label class="border border-gray-300 dark:border-gray-700 rounded-md relative flex items-center bg-white dark:bg-gray-800">
                <span class="sr-only">{{ trans('curator::views.panel.search_label') }}</span>
                <x-filament::icon
                    alias="curator::icons.check"
                    icon="heroicon-s-magnifying-glass"
                    class="w-4 h-4 absolute top-1.5 left-2 rtl:left-0 rtl:right-2 dark:text-gray-500"
                />
                <input
                    type="search"
                    placeholder="{{ trans('curator::views.panel.search_placeholder') }}"
                    wire:model.live.debounce.500ms="search"
                    class="block w-full transition text-xs py-1 !ps-8 !pe-3 duration-75 border-none focus:ring-1 focus:ring-inset focus:ring-primary-600 disabled:opacity-70 bg-transparent placeholder-gray-700 dark:placeholder-gray-400"
                />
                <svg fill="none" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="animate-spin h-4 w-4 text-gray-400 dark:text-gray-500 sm absolute right-2" wire:loading.delay wire:target="search">
                    <path clip-rule="evenodd" d="M12 19C15.866 19 19 15.866 19 12C19 8.13401 15.866 5 12 5C8.13401 5 5 8.13401 5 12C5 15.866 8.13401 19 12 19ZM12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill-rule="evenodd" fill="currentColor" opacity="0.2"></path>
                    <path d="M2 12C2 6.47715 6.47715 2 12 2V5C8.13401 5 5 8.13401 5 12H2Z" fill="currentColor"></path>
                </svg>
            </label>
        </div>
    </div>
    <!-- End Toolbar -->

    <div class="flex-1 relative flex flex-col lg:flex-row overflow-hidden">

        <!-- Gallery -->
        <div class="curator-panel-gallery flex-1 h-full overflow-auto p-4">
            @if($layout === 'grid')
                <ul class="curator-picker-grid">
                    @forelse ($files as $file)
                        <li
                            wire:key="media-{{ $file['id'] }}" class="relative aspect-square"
                            x-bind:class="{
                                'opacity-40': $wire.selected.length > 0 && !isSelected('{{ $file['id'] }}')
                            }"
                        >

                            <button
                                type="button"
                                x-on:click="handleItemClick('{{ $file['id'] }}', $event)"
                                class="block w-full h-full overflow-hidden bg-gray-700 rounded-sm"
                            >
                                @if (str_contains($file['type'], 'image'))
                                    <img
                                        src="{{ $file['thumbnail_url'] }}"
                                        alt="{{ $file['alt'] ?? '' }}"
                                        width="300"
                                        height="300"
                                        class="block w-full h-full checkered"
                                    />
                                @else
                                    <div class="curator-document-image grid place-items-center w-full h-full text-xs uppercase relative">
                                        <div class="relative grid place-items-center w-full h-full">
                                            @if (str_contains($file['type'], 'video'))
                                                <x-filament::icon
                                                    alias="curator::icons.video-camera"
                                                    icon="heroicon-o-video-camera"
                                                    class="w-16 h-16 opacity-20"
                                                />
                                            @else
                                                <x-filament::icon
                                                    alias="curator::icons.document"
                                                    icon="heroicon-o-document"
                                                    class="w-16 h-16 opacity-20"
                                                />
                                            @endif
                                        </div>
                                        <span class="block absolute">{{ $file['ext'] }}</span>
                                    </div>
                                @endif
                            </button>

                            <p class="text-xs truncate absolute bottom-0 inset-x-0 px-1 pb-1 pt-4 text-white bg-gradient-to-t from-black/80 to-transparent pointer-events-none">
                                {{ $file['pretty_name'] }}
                            </p>

                            <button
                                type="button"
                                x-on:click="handleItemClick('{{ $file['id'] }}', $event)"
                                x-show="isSelected('{{ $file['id'] }}')"
                                x-cloak
                                class="absolute inset-0 flex items-center justify-center w-full h-full rounded shadow text-primary-600 bg-primary-500/20 ring-2 ring-primary-500"
                            >
                                <span class="flex items-center justify-center w-8 h-8 text-white rounded-full bg-primary-500 drop-shadow">
                                    <x-filament::icon
                                        alias="curator::icons.check"
                                        icon="heroicon-s-check"
                                        class="w-5 h-5"
                                    />
                                </span>
                                <span class="sr-only">
                                    {{ trans('curator::views.panel.deselect') }}
                                </span>
                            </button>
                        </li>
                    @empty
                        <li class="col-span-3 sm:col-span-4 md:col-span-6 lg:col-span-8">
                            {{ trans('curator::views.panel.empty') }}
                        </li>
                    @endforelse
                </ul>
            @else
                <!-- List View Layout -->
                <div class="custom-list-container">
                    <div class="custom-list-header">
                        <div style="width: 48px; text-align: center;">Preview</div>
                        <div style="flex: 1; padding: 0 1rem;">Tên file</div>
                        <div style="width: 120px; padding: 0 0.5rem;">Thư mục</div>
                        <div style="width: 80px; padding: 0 0.5rem;">Định dạng</div>
                        <div style="width: 80px; padding: 0 0.5rem;">Kích thước</div>
                        <div style="width: 140px; padding: 0 0.5rem; text-align: right;">Ngày tạo</div>
                    </div>
                    @forelse ($files as $file)
                        <div
                            wire:key="media-list-{{ $file['id'] }}"
                            x-on:click="handleItemClick('{{ $file['id'] }}', $event)"
                            class="custom-list-row"
                            x-bind:class="{
                                'is-selected': isSelected('{{ $file['id'] }}'),
                                'is-dimmed': $wire.selected.length > 0 && !isSelected('{{ $file['id'] }}')
                            }"
                        >
                            <!-- Thumbnail / Icon -->
                            <div class="custom-list-thumb checkered">
                                @if (str_contains($file['type'], 'image'))
                                    <img src="{{ $file['thumbnail_url'] }}" alt="{{ $file['alt'] ?? '' }}" />
                                @else
                                    <div style="font-size: 10px; text-transform: uppercase; font-weight: bold; color: #6b7280;">
                                        {{ $file['ext'] }}
                                    </div>
                                @endif
                            </div>

                            <!-- Name / Info -->
                            <div class="custom-list-info">
                                <p class="custom-list-name" title="{{ $file['pretty_name'] }}">
                                    {{ $file['pretty_name'] }}
                                </p>
                                @if (isset($file['title']) && $file['title'] !== $file['name'])
                                    <p class="custom-list-title">
                                        {{ $file['title'] }}
                                    </p>
                                @endif
                            </div>

                            <!-- Directory -->
                            <div class="custom-list-dir">
                                <span class="custom-list-dir-badge">
                                    {{ $file['directory'] ?: 'root' }}
                                </span>
                            </div>

                            <!-- Ext -->
                            <div class="custom-list-ext">
                                {{ $file['ext'] }}
                            </div>

                            <!-- Size -->
                            <div class="custom-list-size">
                                {{ isset($file['size']) ? number_format($file['size'] / 1024, 1) . ' KB' : '-' }}
                            </div>

                            <!-- Created At -->
                            <div class="custom-list-date">
                                {{ isset($file['created_at']) ? \Carbon\Carbon::parse($file['created_at'])->format('Y-m-d H:i') : '-' }}
                            </div>

                            <!-- Checkmark overlay for selection -->
                            <div x-show="isSelected('{{ $file['id'] }}')" style="position: absolute; top: 1.25rem; right: 1rem; display: flex; align-items: center; justify-content: center; pointer-events: none;">
                                <span style="display: flex; align-items: center; justify-content: center; width: 1.25rem; height: 1.25rem; color: #ffffff; border-radius: 9999px; background-color: rgb(234, 88, 12); box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
                                    <x-filament::icon
                                        alias="curator::icons.check"
                                        icon="heroicon-s-check"
                                        style="width: 0.875rem; height: 0.875rem;"
                                    />
                                </span>
                            </div>
                        </div>
                    @empty
                        <div style="padding: 1.5rem; text-align: center; font-size: 0.875rem; color: #6b7280; width: 100%;">
                            {{ trans('curator::views.panel.empty') }}
                        </div>
                    @endforelse
                </div>
            @endif
        </div>
        <!-- End Gallery -->

        <!-- Sidebar -->
        <div class="curator-panel-sidebar w-full lg:h-full lg:max-w-xs overflow-auto bg-gray-100 dark:bg-gray-900/30 flex flex-col shadow-top lg:shadow-none z-[1]">
            <div class="flex-1 overflow-hidden">
                <div class="flex flex-col h-full overflow-y-auto">
                    <h4 class="font-bold py-2 px-4 mb-0">
                        <span>
                            {{
                                count($selected) === 1
                                    ? trans('curator::views.panel.edit_media')
                                    : trans('curator::views.panel.add_files')
                            }}
                        </span>
                    </h4>

                    <div class="flex-1 overflow-auto px-4 pb-4">
                        <div class="h-full">
                            <div class="mb-4 mt-px">
                                {{ $this->form }}
                            </div>
                            <x-filament-actions::modals />
                        </div>
                    </div>

                    <div class="flex items-center justify-start mt-auto gap-3 py-3 px-4 border-t border-gray-300 bg-gray-200 dark:border-gray-800 dark:bg-black/10">
                        @if (count($selected) !== 1)
                            <div>
                                @if ($this->addFilesAction->isVisible())
                                    {{ $this->addFilesAction }}
                                @endif
                                {{ $this->addInsertFilesAction }}
                            </div>
                        @endif
                        @if (count($selected) === 1)
                            <div class="flex gap-3">
                                @if ($this->updateFileAction->isVisible())
                                    {{ $this->updateFileAction }}
                                @endif
                                {{ $this->cancelEditAction }}
                            </div>
                        @endif
                        @if (count($selected) > 0)
                            <div class="ml-auto">
                                {{ $this->insertMediaAction }}
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
        <!-- End Sidebar -->
        <script>
            (function() {
                console.log('[DEBUG-MEDIA] Custom Curator Panel Blade template script loaded');
                window.addEventListener('insert-content', function (event) {
                    console.log('[DEBUG-MEDIA] insert-content event dispatched to window:', event.detail);
                });
                window.addEventListener('insert-block', function (event) {
                    console.log('[DEBUG-MEDIA] insert-block event dispatched to window:', event.detail);
                });

                // Livewire upload events
                window.addEventListener('livewire:upload-start', function (event) {
                    console.log('[DEBUG-MEDIA] livewire:upload-start event:', event);
                });
                window.addEventListener('livewire:upload-finish', function (event) {
                    console.log('[DEBUG-MEDIA] livewire:upload-finish event:', event);
                });
                window.addEventListener('livewire:upload-error', function (event) {
                    console.error('[DEBUG-MEDIA] livewire:upload-error event:', event);
                });
                window.addEventListener('livewire:upload-progress', function (event) {
                    console.log('[DEBUG-MEDIA] livewire:upload-progress event:', event.detail.progress + '%');
                });

                // Global error logging
                window.addEventListener('error', function (event) {
                    console.error('[DEBUG-MEDIA] Global JS Error:', event.error || event.message);
                });
                window.addEventListener('unhandledrejection', function (event) {
                    console.error('[DEBUG-MEDIA] Unhandled Promise Rejection:', event.reason);
                });
            })();
        </script>
    </div>
</div>
