<?php

namespace App\Services\Client;

use App\Repositories\Client\JobCategoryRepository;

class JobCategoryService
{
    protected JobCategoryRepository $categoryRepository;

    public function __construct(JobCategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    /**
     * Get all active categories for the client UI.
     */
    public function getActiveCategories()
    {
        return $this->categoryRepository->getActiveCategories();
    }
}
