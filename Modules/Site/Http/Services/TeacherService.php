<?php

namespace Modules\Site\Http\Services;

use Modules\Site\Http\Interface\TeacherInterface;

class TeacherService
{
    protected $teacherRepository;
    public function __construct(TeacherInterface $teacherRepository) {
        $this->teacherRepository = $teacherRepository;
    }
    //-------------------------------------------
    public function getActiveTeachers($limit = 10) {
        return $this->teacherRepository->getActiveTeacher($limit);
    }  
    public function getActiveFilterTeachers($limit = 10) {
        return $this->teacherRepository->getActiveTeacher($limit);
    }
}
