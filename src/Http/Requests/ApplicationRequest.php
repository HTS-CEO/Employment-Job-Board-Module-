<?php

namespace Botble\JobBoard\Http\Requests;

use Botble\Support\Http\Requests\Request;

class ApplicationRequest extends Request
{
    public function rules(): array
    {
        return [
            'job_id'   => 'required',
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255',
            'phone'    => 'required|string|max:20',
            'photo'   => 'nullable',
            'availability' => 'nullable|string',
        ];
    }

    public function attributes(): array
    {
        return [
            'job_id'   => trans('plugins/job-board::job-board.job'),
            'name'     => trans('plugins/job-board::application.name'),
            'email'    => trans('plugins/job-board::application.email'),
            'phone'    => trans('plugins/job-board::application.phone'),
            'photo'   => trans('plugins/job-board::application.photo'),
            'availability' => trans('plugins/job-board::application.availability'),
        ];
    }
}
