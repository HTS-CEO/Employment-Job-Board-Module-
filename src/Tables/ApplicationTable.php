<?php
namespace Botble\JobBoard\Tables;

use Botble\JobBoard\Models\Application;
use Botble\JobBoard\Models\JobBoard;
use Botble\Table\Abstracts\TableAbstract;
use Botble\Table\Actions\DeleteAction;
use Botble\Table\Actions\EditAction;
use Botble\Table\BulkActions\DeleteBulkAction;
use Botble\Table\BulkChanges\CreatedAtBulkChange;
use Botble\Table\BulkChanges\NameBulkChange;
use Botble\Table\BulkChanges\StatusBulkChange;
use Botble\Table\Columns\CreatedAtColumn;
use Botble\Table\Columns\IdColumn;
use Botble\Table\Columns\NameColumn;
use Botble\Table\Columns\EmailColumn;
use Botble\Table\HeaderActions\CreateHeaderAction;
use Illuminate\Database\Eloquent\Builder;
use Botble\Table\Columns\Column;
use Botble\Table\Columns\FormattedColumn;

class ApplicationTable extends TableAbstract
{
    public function setup(): void
    {
        $this
            ->model(Application::class)
            ->addColumns([
                IdColumn::make(),
                NameColumn::make()->route('application.edit'),
                FormattedColumn::make('job_id')
                    ->title(trans('plugins/job-board::job-board.name'))
                    ->alignStart()
                    ->withEmptyState()
                    ->getValueUsing(fn (FormattedColumn $column) => $this->getJobName($column->getItem())),
                EmailColumn::make(),
                CreatedAtColumn::make(),
            ])
            ->addHeaderAction(CreateHeaderAction::make()->route('application.create'))
            ->addActions([
                EditAction::make()->route('application.edit'),
                DeleteAction::make()->route('application.destroy'),
            ])
            ->addBulkAction(DeleteBulkAction::make()->permission('application.index'))
            ->addBulkChanges([
                NameBulkChange::make(),
                StatusBulkChange::make(),
                CreatedAtBulkChange::make(),
            ])
            ->queryUsing(function (Builder $query) {
                // Ensure the 'job' relationship is eager-loaded with the query
                return $query->with('job') // Load the job relationship
                    ->select([
                        'id',
                        'job_id',
                        'name',
                        'email',
                        'created_at',
                    ]);
            });
    }

    // Add a helper function to handle null job relationships
    protected function getJobName($item)
    {
        return $item->job ? $item->job->name : trans('plugins/job-board::job-board.no_job'); // Return a fallback value if no job
    }
}
