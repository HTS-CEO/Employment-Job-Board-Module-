<?php


namespace Botble\JobBoard\Http\Requests;

use Botble\Base\Enums\BaseStatusEnum;
use Botble\Support\Http\Requests\Request;
use Illuminate\Validation\Rule;
class JobBoardRequest extends Request
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required',
            'status' => 'required|in:draft,pending,published',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => trans('plugins/job-board::job-board.name'),
            'description' => trans('plugins/job-board::job-board.description'),
            'location' => trans('plugins/job-board::job-board.location'),

            'status' => trans('plugins/job-board::job-board.status'),
        ];
    }
}
