<?php

namespace Botble\JobBoard\Http\Controllers;
use Botble\Base\Http\Controllers\BaseController;
use Botble\Base\Supports\Breadcrumb;
use Botble\JobBoard\Models\JobBoard;
use Botble\JobBoard\Tables\JobBoardTable;
use Botble\JobBoard\Forms\JobBoardForm;
use Botble\JobBoard\Http\Requests\JobBoardRequest;
use Botble\Base\Http\Actions\DeleteResourceAction;



class JobController extends BaseController
{
    protected function breadcrumb(): Breadcrumb
    {
        return parent::breadcrumb()
            ->add(trans('plugins/job-board::job-board.name'))
            ->add(trans('plugins/job-board::job.list'), route('job.index'));
    }

    public function index(JobBoardTable $table)
    {
        $this->pageTitle(trans('plugins/job-board::job.list'));

        return $table->renderTable();
    }

    public function show($id)
    {
        $job = JobBoard::findOrFail($id);
        return view('jobboard::jobs.show', compact('job'));
    }

    public function listings()
    {
        $jobs = JobBoard::where('status', 'published')->get();
        return view('jobboard::jobs.listings', compact('jobs'));
    }

    public function edit(JobBoard $job)
    {
        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $job->name,'description'=> $job->description,'status' => $job->status]));

        return JobBoardForm::createFromModel($job)->renderForm();
    }


    public function update(JobBoard $job, JobBoardRequest $request)
    {
        JobBoardForm::createFromModel($job)->setRequest($request)->save();

        return $this
            ->httpResponse()
            ->setPreviousRoute('job.index')
            ->withUpdatedSuccessMessage();
    }

    public function destroy(JobBoard $job)
    {
        return DeleteResourceAction::make($job);
    }

    public function create()
    {
        $this->pageTitle(trans('plugins/job-board::job-board.create'));

        return JobBoardForm::create()->renderForm();
    }

    public function store(JobBoardRequest $request)
    {
        $form = JobBoardForm::create()->setRequest($request);
        $form->save();

        return $this
            ->httpResponse()
            ->setPreviousRoute('job.index')
            ->setNextRoute('job.edit', $form->getModel()->getKey())
            ->withCreatedSuccessMessage();
    }
}
