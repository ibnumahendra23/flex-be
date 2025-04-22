<?php

namespace App\Repositories;

interface ProjectRepositoryInterface
{
    public function find($id);
    public function getAll();
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function paginate($perPage = 15, $columns = ['*'], $pageName = 'page', $page = null);
}
