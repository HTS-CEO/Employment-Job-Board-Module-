<?php

namespace Botble\JobBoard\Forms;

use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\Fields\TextareaField;
use Botble\Base\Forms\Fields\MediaFileField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\FieldOptions\TextFieldOption;
use Botble\Base\Forms\FormAbstract;
use Botble\JobBoard\Http\Requests\ApplicationRequest;
use Botble\JobBoard\Models\{Application,JobBoard};
use Botble\Base\Forms\FieldOptions\TextFieldOption;
use Botble\Base\Forms\FieldOptions\TextareaFieldOption;
use Botble\Base\Forms\FieldOptions\MediaFileFieldOption;
use Botble\Base\Forms\FieldOptions\SelectFieldOption;

class ApplicationForm extends FormAbstract
{
    public function setup(): void
    {
        $this
            ->model(Application::class)
            ->setValidatorClass(ApplicationRequest::class)
            ->add('name', TextField::class, TextFieldOption::make()
                ->label(trans('plugins/job-board::application.name'))
                ->required()
            )
            ->add('email', TextField::class, TextFieldOption::make()
                ->label(trans('plugins/job-board::application.email'))
                ->required()
            )
            ->add('phone', TextField::class, TextFieldOption::make()
                ->label(trans('plugins/job-board::application.phone'))
                ->required()
            )
            ->add('photo', MediaFileField::class, MediaFileFieldOption::make()
                ->label(trans('plugins/job-board::application.photo'))
                ->required()
            )
            ->add('availability', TextField::class, TextFieldOption::make()
                ->label(trans('plugins/job-board::application.availability'))
            )
            ->add('job_id', SelectField::class, SelectFieldOption::make()
                ->label(trans('plugins/job-board::job-board.name'))
                ->choices($this->getJobChoices())
                ->required()
            )
            ->setBreakFieldPoint('job_id');
    }


    protected function getJobChoices(): array
    {
        // Ensure the JobBoard model is correctly imported
        return JobBoard::pluck('name', 'id')->toArray();
    }



}
