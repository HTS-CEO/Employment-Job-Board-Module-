<?php

namespace Botble\JobBoard\Models;
use Botble\Base\Models\BaseModel;


class JobBoard extends BaseModel
{
    protected $table = 'job_boards';
    protected $fillable = ['name','location','description','slug','status'];
}
