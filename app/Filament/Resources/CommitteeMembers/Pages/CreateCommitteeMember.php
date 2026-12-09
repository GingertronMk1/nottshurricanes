<?php

namespace App\Filament\Resources\CommitteeMembers\Pages;

use App\Filament\Resources\CommitteeMembers\CommitteeMemberResource;
use App\Filament\Resources\CommitteeMembers\Schemas\CommitteeMemberForm;
use Filament\Resources\Pages\CreateRecord;

class CreateCommitteeMember extends CreateRecord
{
    protected static string $resource = CommitteeMemberResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return CommitteeMemberForm::resolveImageData($data);
    }
}
