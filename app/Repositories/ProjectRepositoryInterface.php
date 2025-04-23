<?php

namespace App\Repositories;

interface ProjectRepositoryInterface
{
    public function paginate($request);
    public function find($id);
    public function findOrFail($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
