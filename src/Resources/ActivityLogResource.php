<?php

namespace GordeevPro\FilamentActivityLog\Resources;

use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use GordeevPro\FilamentActivityLog\ActivityLogPlugin;
use GordeevPro\FilamentActivityLog\Enums\ActivityEvent;
use GordeevPro\FilamentActivityLog\Models\ActivityLog;
use GordeevPro\FilamentActivityLog\Resources\Pages\ListActivityLogs;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ActivityLogResource extends Resource
{
    public static function getModel(): string
    {
        return (string) config('filament-activity-log.model', ActivityLog::class);
    }

    public static function getNavigationGroup(): ?string
    {
        return ActivityLogPlugin::get()->getNavigationGroup();
    }

    public static function getNavigationLabel(): string
    {
        return ActivityLogPlugin::get()->getNavigationLabel();
    }

    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return ActivityLogPlugin::get()->getNavigationIcon();
    }

    public static function getNavigationSort(): ?int
    {
        return ActivityLogPlugin::get()->getNavigationSort();
    }

    public static function getModelLabel(): string
    {
        return __('filament-activity-log::activity-log.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return ActivityLogPlugin::get()->getNavigationLabel();
    }

    public static function canViewAny(): bool
    {
        return ActivityLogPlugin::get()->isAuthorized();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('filament-activity-log::activity-log.sections.event'))
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->contained(false)
                ->columnSpanFull()
                ->schema([
                    TextEntry::make('created_at')->label(__('filament-activity-log::activity-log.fields.created_at'))->inlineLabel()->dateTime('Y-m-d H:i:s'),
                    TextEntry::make('event')->label(__('filament-activity-log::activity-log.fields.event'))->inlineLabel()->badge(),
                    TextEntry::make('log_name')->label(__('filament-activity-log::activity-log.fields.log_name'))->inlineLabel()->badge()->color('gray'),
                    TextEntry::make('description')->label(__('filament-activity-log::activity-log.fields.description'))->inlineLabel()->placeholder('—'),
                ]),
            Section::make(__('filament-activity-log::activity-log.sections.changes'))
                ->icon(Heroicon::OutlinedArrowsRightLeft)
                ->contained(false)
                ->columnSpanFull()
                ->visible(fn (ActivityLog $record): bool => $record->changes() !== [])
                ->schema([
                    RepeatableEntry::make('changes')
                        ->hiddenLabel()
                        ->state(fn (ActivityLog $record): array => $record->changes())
                        ->table([
                            TableColumn::make(__('filament-activity-log::activity-log.fields.field')),
                            TableColumn::make(__('filament-activity-log::activity-log.fields.old')),
                            TableColumn::make(__('filament-activity-log::activity-log.fields.new')),
                        ])
                        ->schema([
                            TextEntry::make('field')->weight(FontWeight::Medium),
                            TextEntry::make('old')->color('gray')->wrap(),
                            TextEntry::make('new')->wrap(),
                        ]),
                ]),
            Section::make(__('filament-activity-log::activity-log.sections.context'))
                ->icon(Heroicon::OutlinedUsers)
                ->contained(false)
                ->columnSpanFull()
                ->schema([
                    TextEntry::make('causer_label')
                        ->label(__('filament-activity-log::activity-log.fields.causer'))
                        ->inlineLabel()
                        ->state(fn (ActivityLog $record): string => $record->causerLabel())
                        ->url(fn (ActivityLog $record): ?string => ActivityLogPlugin::get()->resolveCauserUrl($record)),
                    TextEntry::make('subject_label')
                        ->label(__('filament-activity-log::activity-log.fields.subject'))
                        ->inlineLabel()
                        ->state(fn (ActivityLog $record): string => $record->subjectLabel()),
                    TextEntry::make('ip')->label(__('filament-activity-log::activity-log.fields.ip'))->inlineLabel()->placeholder('—')->copyable(),
                    TextEntry::make('host')->label(__('filament-activity-log::activity-log.fields.host'))->inlineLabel()->placeholder('—'),
                    TextEntry::make('user_agent')->label(__('filament-activity-log::activity-log.fields.user_agent'))->inlineLabel()->placeholder('—'),
                    TextEntry::make('referrer')->label(__('filament-activity-log::activity-log.fields.referrer'))->inlineLabel()->placeholder('—'),
                ]),
            Section::make(__('filament-activity-log::activity-log.sections.raw'))
                ->icon(Heroicon::OutlinedCodeBracket)
                ->collapsible()
                ->collapsed()
                ->columnSpanFull()
                ->schema([
                    TextEntry::make('properties')
                        ->hiddenLabel()
                        ->state(fn (ActivityLog $record): ?string => $record->readableProperties())
                        ->placeholder('—')
                        ->copyable()
                        ->fontFamily('mono')
                        ->size('xs'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('causer'))
            ->defaultSort('created_at', 'desc')
            ->recordClasses(fn (ActivityLog $record): ?string => in_array($record->event, [ActivityEvent::FailedLogin, ActivityEvent::Lockout], true)
                ? 'bg-danger-50 dark:bg-danger-950/50'
                : null)
            ->emptyStateHeading(__('filament-activity-log::activity-log.empty_heading'))
            ->emptyStateDescription(__('filament-activity-log::activity-log.empty_description'))
            ->emptyStateIcon(Heroicon::OutlinedClipboardDocumentList)
            ->columns([
                TextColumn::make('created_at')
                    ->label(__('filament-activity-log::activity-log.fields.created_at'))
                    ->dateTime('Y-m-d H:i:s')
                    ->sortable()
                    ->weight(FontWeight::Medium),
                TextColumn::make('event')
                    ->label(__('filament-activity-log::activity-log.fields.event'))
                    ->badge(),
                TextColumn::make('log_name')
                    ->label(__('filament-activity-log::activity-log.fields.log_name'))
                    ->badge()
                    ->color('gray')
                    ->toggleable(),
                TextColumn::make('causer_label')
                    ->label(__('filament-activity-log::activity-log.fields.causer'))
                    ->state(fn (ActivityLog $record): string => $record->causerLabel()),
                TextColumn::make('subject_label')
                    ->label(__('filament-activity-log::activity-log.fields.subject'))
                    ->state(fn (ActivityLog $record): string => $record->subjectLabel())
                    ->toggleable(),
                TextColumn::make('description')
                    ->label(__('filament-activity-log::activity-log.fields.description'))
                    ->limit(60)
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('ip')
                    ->label(__('filament-activity-log::activity-log.fields.ip'))
                    ->searchable()
                    ->copyable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->label(__('filament-activity-log::activity-log.fields.event'))
                    ->options(ActivityEvent::class),
                Filter::make('created_at')
                    ->label(__('filament-activity-log::activity-log.fields.created_at'))
                    ->schema([
                        DatePicker::make('from')->label(__('filament-activity-log::activity-log.filters.from')),
                        DatePicker::make('until')->label(__('filament-activity-log::activity-log.filters.until')),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '>=', $date))
                        ->when($data['until'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '<=', $date))),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make()->slideOver()->modalWidth(Width::TwoExtraLarge),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivityLogs::route('/'),
        ];
    }
}
