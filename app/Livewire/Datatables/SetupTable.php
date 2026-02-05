<?php

namespace App\Livewire\Datatables;

use App\Models\Setup_Table;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;


class SetupTable extends DataTableComponent
{
    public $table_name;

    public function mount($table)

    {
        $this->table_name = $table['table'] ?? null;
    
        if (!$this->table_name || !\Schema::hasTable($this->table_name)) {
            abort(404, "Table not found");
        }

        $this->dispatch('table-name-ready', table_name: $this->table_name);
    }

    public function builder(): Builder
    {
        return Setup_Table::table($this->table_name);
    }

    public function configure(): void
    {
        $columns = Schema::getColumnListing($this->table_name);
        $primaryKey = $columns[0] ?? 'id';
    
        $this
        ->setPrimaryKey($primaryKey)
        ->setSearchPlaceholder('Search This Table')
        ->setPerPageAccepted([10, 25, 50, 100])
        ->setFiltersVisibilityEnabled();
    }

    public function columns(): array
    {
        $cols = [];
        $columns = Schema::getColumnListing($this->table_name);
        $primaryKey = $columns[0] ?? 'id';

        foreach ($columns as $item) {
            $cols[] = Column::make(ucwords(str_replace('_', ' ', $item)), $item)->sortable()->searchable();
        }
        $cols[] = Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->$primaryKey, 'id_ky'=>$primaryKey, 't_name' => $this->table_name]))->html();

        return $cols;
    }
}
