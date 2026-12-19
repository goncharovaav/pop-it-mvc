<?php

namespace Controller;

use Model\Discipline;
use Model\Group;
use Model\GroupDiscipline;
use Model\Performance;
use Model\Student;
use Model\User;
use Src\Request;
use Src\View;

class Dean
{
   //Администратор: список сотрудников деканата
   public function users(Request $request): string
   {
       return (new View())->render('dean.users', ['users' => User::all()]);
   }

   //Студенты: добавление, изменение, удаление
   public function students(Request $request): string
   {
       $message = $this->handle($request, Student::class, ['last_name', 'first_name', 'middle_name',
           'gender', 'birth_date', 'address', 'group_id'], ['last_name', 'first_name', 'group_id']);
       return (new View())->render('dean.students', [
           'students' => Student::all(),
           'groups' => Group::all(),
           'message' => $message
       ]);
   }

   //Группы
   public function groups(Request $request): string
   {
       $message = $this->handle($request, Group::class, ['name'], ['name']);
       return (new View())->render('dean.groups', [
           'groups' => Group::all(),
           'message' => $message
       ]);
   }

   //Дисциплины
   public function disciplines(Request $request): string
   {
       $message = $this->handle($request, Discipline::class, ['name'], ['name']);
       return (new View())->render('dean.disciplines', [
           'disciplines' => Discipline::all(),
           'message' => $message
       ]);
   }

   //Прикрепление дисциплины к группе и просмотр по курсу/семестру
   public function groupDisciplines(Request $request): string
   {
       $data = $request->all();
       $message = '';
       if ($request->method === 'POST') {
           $action = $data['action'] ?? '';
           if ($action === 'add') {
               $required = ['group_id', 'discipline_id', 'course', 'semester', 'total_hours', 'control_type'];
               if ($this->filled($data, $required)) {
                   GroupDiscipline::create($data);
                   $message = 'Дисциплина прикреплена к группе';
               } else {
                   $message = 'Заполните все поля';
               }
           } elseif ($action === 'delete' && !empty($data['id'])) {
               GroupDiscipline::destroy($data['id']);
               $message = 'Запись удалена';
           }
       }

       $query = GroupDiscipline::query();
       if (!empty($data['group_id'])) {
           $query->where('group_id', $data['group_id']);
       }
       if (!empty($data['course'])) {
           $query->where('course', $data['course']);
       }
       if (!empty($data['semester'])) {
           $query->where('semester', $data['semester']);
       }

       return (new View())->render('dean.group_disciplines', [
           'items' => $query->get(),
           'groups' => Group::all(),
           'disciplines' => Discipline::all(),
           'group_id' => $data['group_id'] ?? '',
           'course' => $data['course'] ?? '',
           'semester' => $data['semester'] ?? '',
           'message' => $message
       ]);
   }

   //Успеваемость: постановка оценок и просмотр по группе/студенту
   public function performance(Request $request): string
   {
       $data = $request->all();
       $message = '';
       if ($request->method === 'POST') {
           $action = $data['action'] ?? '';
           if ($action === 'add') {
               $required = ['student_id', 'group_discipline_id', 'grade', 'date'];
               if ($this->filled($data, $required) && $data['grade'] >= 2 && $data['grade'] <= 5) {
                   $data['date'] = $data['date'] ?: date('Y-m-d');
                   Performance::create($data);
                   $message = 'Оценка добавлена';
               } else {
                   $message = 'Проверьте студента, дисциплину, оценку (2–5) и дату';
               }
           } elseif ($action === 'delete' && !empty($data['id'])) {
               Performance::destroy($data['id']);
               $message = 'Оценка удалена';
           }
       }

       $query = Performance::query();
       if (!empty($data['group_id'])) {
           $query->whereHas('student', function ($q) use ($data) {
               $q->where('group_id', $data['group_id']);
           });
       }
       if (!empty($data['group_discipline_id'])) {
           $query->where('group_discipline_id', $data['group_discipline_id']);
       }
       if (!empty($data['student_id'])) {
           $query->where('student_id', $data['student_id']);
       }

       return (new View())->render('dean.performance', [
           'items' => $query->get(),
           'students' => Student::all(),
           'groupDisciplines' => GroupDiscipline::all(),
           'groups' => Group::all(),
           'student_id' => $data['student_id'] ?? '',
           'group_id' => $data['group_id'] ?? '',
           'group_discipline_id' => $data['group_discipline_id'] ?? '',
           'message' => $message
       ]);
   }

   //Общая обработка добавления/изменения/удаления для справочников
   private function handle(Request $request, string $model, array $fields, array $required): string
   {
       if ($request->method !== 'POST') {
           return '';
       }
       $data = $request->all();
       $action = $data['action'] ?? '';

       if ($action === 'delete' && !empty($data['id'])) {
           $model::destroy($data['id']);
           return 'Запись удалена';
       }
       if ($action === 'edit' && !empty($data['id'])) {
           if (!$this->filled($data, $required)) {
               return 'Заполните обязательные поля';
           }
           $model::find($data['id'])->update(array_intersect_key($data, array_flip($fields)));
           return 'Запись изменена';
       }
       if ($action === 'add') {
           if (!$this->filled($data, $required)) {
               return 'Заполните обязательные поля';
           }
           $model::create(array_intersect_key($data, array_flip($fields)));
           return 'Запись добавлена';
       }
       return '';
   }

   private function filled(array $data, array $fields): bool
   {
       foreach ($fields as $field) {
           if (!isset($data[$field]) || trim((string)$data[$field]) === '') {
               return false;
           }
       }
       return true;
   }
}
