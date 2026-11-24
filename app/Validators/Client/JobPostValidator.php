<?php

namespace App\Validators\Client;

use Core\Validators\BaseValidator;

class JobPostValidator extends BaseValidator
{
    /**
     * Rules for storing a new job post.
     */
    public static function validateStore($id = null): array
    {
        return [
            'title' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:job_categories,id',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'benefits' => 'nullable|string',
            'company_name' => 'nullable|string|max:255',
            'location' => 'required|string|max:255',
            'working_time' => 'nullable|string|max:255',
            'working_hours' => 'nullable|string|max:255',
            'salary_range' => 'nullable|string|max:100',
            'job_type' => 'required|string|in:full-time,part-time,contract,freelance,internship',
            'experience_level' => 'nullable|string|max:255',
            'vacancies' => 'nullable|string|max:255',
            'expires_at' => 'nullable|date|after:today',
            'status' => 'nullable|string|in:draft,published,expired,archived',
        ];
    }
}
