<?php

namespace App\Filament\Pages;

use App\Enums\PageContentSlot;
use App\Services\PageContentService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class ManagePageContents extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'Page Content';

    protected static ?string $title = 'Page Content';

    protected static ?string $slug = 'page-content';

    protected string $view = 'filament.pages.manage-page-contents';

    /**
     * @return array<string, list<array{
     *     slot: string,
     *     label: string,
     *     description: string,
     *     preview: string,
     *     is_custom: bool,
     * }>>
     */
    public function getGroupedSlots(): array
    {
        $pageContentService = app(PageContentService::class);
        $grouped = [];

        foreach (PageContentSlot::grouped() as $group => $slots) {
            $grouped[$group] = array_map(
                static function (PageContentSlot $slot) use ($pageContentService): array {
                    $markdown = $pageContentService->markdown($slot);
                    $preview = Str::of(strip_tags(Str::markdown($markdown, [
                        'html_input' => 'strip',
                        'allow_unsafe_links' => false,
                    ])))->squish()->limit(180)->toString();

                    return [
                        'slot' => $slot->value,
                        'label' => $slot->label(),
                        'description' => $slot->description(),
                        'preview' => $preview,
                        'is_custom' => $pageContentService->isCustom($slot),
                    ];
                },
                $slots,
            );
        }

        return $grouped;
    }

    public function editContentAction(): Action
    {
        return Action::make('editContent')
            ->label('Edit Content')
            ->icon(Heroicon::OutlinedPencilSquare)
            ->modalWidth(Width::ThreeExtraLarge)
            ->modalHeading(function (array $arguments): string {
                $slot = $this->resolveSlot($arguments['slot'] ?? null);

                return $slot !== null ? "Edit Content: {$slot->label()}" : 'Edit Content';
            })
            ->modalDescription(function (array $arguments): ?string {
                return $this->resolveSlot($arguments['slot'] ?? null)?->description();
            })
            ->fillForm(function (array $arguments, PageContentService $pageContentService): array {
                $slot = $this->resolveSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return [];
                }

                return [
                    'content' => $pageContentService->markdown($slot),
                ];
            })
            ->schema([
                MarkdownEditor::make('content')
                    ->label('Content (Markdown)')
                    ->required()
                    ->columnSpanFull(),
            ])
            ->action(function (
                array $data,
                array $arguments,
                PageContentService $pageContentService,
            ): void {
                $slot = $this->resolveSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return;
                }

                $content = is_string($data['content'] ?? null) ? trim($data['content']) : '';

                if ($content === '') {
                    Notification::make()
                        ->title('Content cannot be empty')
                        ->warning()
                        ->send();

                    return;
                }

                $pageContentService->update($slot, $content);

                Notification::make()
                    ->title("{$slot->label()} updated")
                    ->success()
                    ->send();
            });
    }

    public function resetContentAction(): Action
    {
        return Action::make('resetContent')
            ->label('Reset to Default')
            ->icon(Heroicon::OutlinedArrowUturnLeft)
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading(function (array $arguments): string {
                $slot = $this->resolveSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return 'Reset Content';
                }

                return "Reset {$slot->label()} to default?";
            })
            ->modalDescription('This will replace your custom copy with the default club copy for this slot.')
            ->action(function (array $arguments, PageContentService $pageContentService): void {
                $slot = $this->resolveSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return;
                }

                $pageContentService->reset($slot);

                Notification::make()
                    ->title("{$slot->label()} reset to default")
                    ->success()
                    ->send();
            });
    }

    protected function resolveSlot(mixed $slotValue): ?PageContentSlot
    {
        if (! is_string($slotValue)) {
            return null;
        }

        return PageContentSlot::tryFrom($slotValue);
    }
}
