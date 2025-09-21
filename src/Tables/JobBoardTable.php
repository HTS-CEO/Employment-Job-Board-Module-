<?php
namespace Botble\JobBoard\Tables;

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
use Botble\Table\Columns\LocationColumn;
use Botble\Table\Columns\StatusColumn;
use Botble\Table\HeaderActions\CreateHeaderAction;
use Illuminate\Database\Eloquent\Builder;

class JobBoardTable extends TableAbstract
{
    public function setup(): void
    {
        $this
            ->model(JobBoard::class)
            ->addColumns([
                IdColumn::make(),
                NameColumn::make()->route('job.edit'), // Correct route for showing job details
               // Correct route for showing job details
                StatusColumn::make(),
                CreatedAtColumn::make(),

            ])
            ->addHeaderAction(CreateHeaderAction::make()->route('job.create')) // Correct route for creating a job
            ->addActions([
                EditAction::make()->route('job.edit'), // Correct route for editing job
                DeleteAction::make()->route('job.destroy'), // Correct route for deleting job
            ])
            ->addBulkAction(DeleteBulkAction::make()->permission('job.index ')) // Correct permission for bulk delete
            ->addBulkChanges([
                NameBulkChange::make(),
                StatusBulkChange::make(),
                CreatedAtBulkChange::make(),
            ])
            ->queryUsing(function (Builder $query) {
                return $query
                    ->select([
                        'id',
                        'name', // Assuming the field in the database is 'title' instead of 'name'
                        'location',
                        'status',
                        'created_at'
                    ]);
            });
    }
}
