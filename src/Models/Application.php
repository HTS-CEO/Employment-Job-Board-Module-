<?php

namespace Botble\JobBoard\Models;
use Botble\Base\Models\BaseModel;

class Application extends BaseModel
{
    protected $table = 'applications';
    protected $fillable = ['job_id','name','email','phone','availability','photo','viewed'];

    protected $casts = [
        // other casts…
        'availability' => 'array',
    ];
    public function job()
    {
        return $this->belongsTo(JobBoard::class, 'job_id'); // 'job_id' is the foreign key column
    }
}
