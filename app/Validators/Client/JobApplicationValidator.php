<?php

namespace App\Validators\Client;

use Core\Validators\BaseValidator;

class JobApplicationValidator extends BaseValidator
{
    /**
     * Rules for applying to a job.
     */
    public static function validateApply($id = null): array
    {
        return [
            'job_post_id' => 'required|integer|exists:job_posts,id',
            'use_profile_cv' => 'nullable|in:1,0,true,false,yes,no,"1","0","true","false"',
            'resume' => 'required_without:use_profile_cv|file|mimes:pdf,jpeg,jpg,png,doc,docx|max:5120', // max 5MB (PDF, Images & Documents)
            'cover_letter' => 'nullable|string|max:2000',
        ];
    }
}
