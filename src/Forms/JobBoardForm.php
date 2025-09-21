<?php

namespace Botble\JobBoard\Forms;

use Botble\Base\Forms\FieldOptions\EditorFieldOption;
use Botble\Base\Forms\FieldOptions\SelectFieldOption;
use Botble\Base\Forms\FieldOptions\StatusFieldOption;
use Botble\Base\Forms\Fields\EditorField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\FieldOptions\TextareaFieldOption;

use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\FormAbstract;
use Botble\JobBoard\Http\Requests\JobBoardRequest;
use Botble\JobBoard\Models\JobBoard;
use Botble\Base\Forms\Fields\TextareaField;
class JobBoardForm extends FormAbstract
{
    public function setup(): void
    {
        $this
            ->model(JobBoard::class)
            ->setValidatorClass(JobBoardRequest::class)  // Replace with JobBoardRequest if you have one
            ->add(
                'name',
                TextField::class,
                TextareaFieldOption::make()
                    ->label(trans('plugins/job-board::job-board.name'))
                    ->required()
            )
            ->add(
                'description',
                TextAreaField::class,
                TextAreaFieldOption::make()
                    ->label(trans('plugins/job-board::job-board.description'))
                    ->required()
                    ->rows(6)
            )
            ->add(
                'location',
                TextAreaField::class,
                TextAreaFieldOption::make()
                    ->label(trans('plugins/job-board::job-board.location'))
                    ->required()

            )

            ->add(
                'status',
                SelectField::class,
                StatusFieldOption::make()
                    ->label(trans('plugins/job-board::job-board.status'))
            )
            ->setBreakFieldPoint('status');  // Define where the form should break (or where fields will be displayed)
    }
}
