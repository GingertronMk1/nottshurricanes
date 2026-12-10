<?php

namespace App\Filament\Resources\CommitteeMembers\Pages;

use App\Filament\Resources\CommitteeMembers\CommitteeMemberResource;
use App\Filament\Resources\CommitteeMembers\Schemas\CommitteeMemberForm;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCommitteeMember extends EditRecord
{
    protected static string $resource = CommitteeMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        return CommitteeMemberForm::resolveImageData($data);
    }
}
