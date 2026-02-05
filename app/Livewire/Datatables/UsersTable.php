<?php

namespace App\Livewire\Datatables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\User;

class UsersTable extends DataTableComponent
{
    public $table_name;
    protected $model = User::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id')
        ->setSearchPlaceholder('Search This Table');
        $this->dispatch('table-name-ready', table_name: 'Users');
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")->sortable()->searchable(),
            Column::make("Name", "name")->sortable()->searchable(),
            Column::make("Email", "email")->sortable(),
            Column::make("Created at", "created_at")->sortable(),
            Column::make("Updated at", "updated_at")->sortable(),
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->id, 'id_ky'=>'id', 't_name' => 'Users']))->html(),
        ];
    }
}
