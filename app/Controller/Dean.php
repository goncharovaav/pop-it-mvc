<?php

namespace Controller;

use Model\Discipline;
use Model\Group;
use Model\GroupDiscipline;
use Model\Performance;
use Model\Student;
use Model\User;
use Src\Request;
use Src\Validator\Validator;
use Src\View;

class Dean
{
   //Администратор: список сотрудников деканата
   public function users(Request $request): string
   {
       return (new View())->render('dean.users', ['users' => User::all()]);
   }

   //Студенты: поиск, добавление, изменение, удаление, загрузка фото
   public function students(Request $request): string
   {
       $message = $this->handleStudent($request);
       $data = $request->all();
       $search = $data['search'] ?? '';

       $query = Student::query();
       if (!empty($search)) {
           $query->where(function ($q) use ($search) {
               $q->where('last_name', 'like', '%' . $search . '%')
                   ->orWhere('first_name', 'like', '%' . $search . '%')
                   ->orWhere('middle_name', 'like', '%' . $search . '%');
           });
       }

       return (new View())->render('dean.students', [
           'students' => $query->get(),
           'groups' => Group::all(),
           'search' => $search,
           'message' => $message
       ]);
   }

   //Группы: поиск и добавление/изменение/удаление
   public function groups(Request $request): string
   {
       $message = $this->handle($request, Group::class, ['name'], ['name']);
       $data = $request->all();
       $search = $data['search'] ?? '';

       $query = Group::query();
       if (!empty($search)) {
           $query->where('name', 'like', '%' . $search . '%');
       }

       return (new View())->render('dean.groups', [
           'groups' => $query->get(),
           'search' => $search,
           'message' => $message
       ]);
   }

   //Дисциплины: поиск и добавление/изменение/удаление
   public function disciplines(Request $request): string
   {
       $message = $this->handle($request, Discipline::class, ['name'], ['name']);
       $data = $request->all();
       $search = $data['search'] ?? '';

       $query = Discipline::query();
       if (!empty($search)) {
           $query->where('name', 'like', '%' . $search . '%');
       }

       return (new View())->render('dean.disciplines', [
           'disciplines' => $query->get(),
           'search' => $search,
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
               $validator = new Validator($data, [
                   'group_id' => ['required', 'numeric'],
                   'discipline_id' => ['required', 'numeric'],
                   'course' => ['required', 'numeric', 'range:1,6'],
                   'semester' => ['required', 'numeric', 'range:1,12'],
                   'total_hours' => ['required', 'numeric', 'range:1,10000'],
                   'control_type' => ['required'],
               ], [
                   'required' => 'Поле :field пусто',
                   'numeric' => 'Поле :field должно быть числом',
                   'range' => 'Поле :field вне допустимого диапазона',
               ]);
               if (!$validator->fails()) {
                   GroupDiscipline::create(array_intersect_key($data, array_flip([
                       'group_id', 'discipline_id', 'course', 'semester', 'total_hours', 'control_type'
                   ])));
                   $message = 'Дисциплина прикреплена к группе';
               } else {
                   $message = $this->validationMessage($validator);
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
               $validator = new Validator($data, [
                   'student_id' => ['required', 'numeric'],
                   'group_discipline_id' => ['required', 'numeric'],
                   'grade' => ['required', 'numeric', 'range:2,5'],
                   'date' => ['required', 'date'],
               ], [
                   'required' => 'Поле :field пусто',
                   'numeric' => 'Поле :field должно быть числом',
                   'range' => 'Поле :field вне допустимого диапазона',
                   'date' => 'Поле :field должно быть датой в формате ГГГГ-ММ-ДД',
               ]);
               if (!$validator->fails()) {
                   Performance::create(array_intersect_key($data, array_flip([
                       'student_id', 'group_discipline_id', 'grade', 'date'
                   ])));
                   $message = 'Оценка добавлена';
               } else {
                   $message = $this->validationMessage($validator);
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

   //Обработка форм студентов: проверка, фото, добавление/изменение/удаление
   private function handleStudent(Request $request): string
   {
       if ($request->method !== 'POST') {
           return '';
       }
       $data = $request->all();
       $action = $data['action'] ?? '';

       if ($action === 'delete' && !empty($data['id'])) {
           $student = Student::find($data['id']);
           if ($student) {
               $this->deletePhoto($student->photo);
               $student->delete();
           }
           return 'Запись удалена';
       }

       if ($action !== 'add' && $action !== 'edit') {
           return '';
       }

       $validator = new Validator($data, [
           'last_name' => ['required'],
           'first_name' => ['required'],
           'group_id' => ['required', 'numeric'],
           'birth_date' => ['date'],
           'photo' => ['image'],
       ], [
           'required' => 'Поле :field пусто',
           'numeric' => 'Поле :field должно быть числом',
           'date' => 'Поле :field должно быть датой в формате ГГГГ-ММ-ДД',
           'image' => 'Поле :field должно быть изображением до 2 МБ',
       ]);

       if ($validator->fails()) {
           return $this->validationMessage($validator);
       }

       $fields = ['last_name', 'first_name', 'middle_name', 'gender', 'birth_date', 'address', 'group_id'];
       $studentData = array_intersect_key($data, array_flip($fields));
       if (empty($studentData['birth_date'])) {
           $studentData['birth_date'] = null;
       }

       $photo = $this->uploadPhoto($request);
       if ($photo !== null) {
           $studentData['photo'] = $photo;
       }

       if ($action === 'add') {
           Student::create($studentData);
           return 'Запись добавлена';
       }

       $student = Student::find($data['id'] ?? 0);
       if (!$student) {
           return 'Запись не найдена';
       }
       if ($photo !== null) {
           $this->deletePhoto($student->photo);
       }
       $student->update($studentData);
       return 'Запись изменена';
   }

   //Сохранение загруженного фото студента в public/uploads/students
   private function uploadPhoto(Request $request): ?string
   {
       $files = $request->files();
       $file = $files['photo'] ?? null;
       if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
           return null;
       }
       if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
           return null;
       }
       $info = @getimagesize($file['tmp_name']);
       if (!$info) {
           return null;
       }
       $extensions = [
           IMAGETYPE_JPEG => 'jpg',
           IMAGETYPE_PNG => 'png',
           IMAGETYPE_GIF => 'gif',
           IMAGETYPE_WEBP => 'webp',
       ];
       $ext = $extensions[$info[2]] ?? null;
       if ($ext === null) {
           return null;
       }
       $dir = dirname(__DIR__, 2) . '/public/uploads/students';
       if (!is_dir($dir)) {
           mkdir($dir, 0777, true);
       }
       $name = 'student_' . uniqid('', true) . '.' . $ext;
       if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
           return null;
       }
       return 'uploads/students/' . $name;
   }

   private function deletePhoto(?string $photo): void
   {
       if (empty($photo)) {
           return;
       }
       $path = dirname(__DIR__, 2) . '/public/' . ltrim($photo, '/\\');
       if (is_file($path)) {
           unlink($path);
       }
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

   private function validationMessage(Validator $validator): string
   {
       $messages = [];
       foreach ($validator->errors() as $fieldErrors) {
           foreach ($fieldErrors as $error) {
               $messages[] = $error;
           }
       }
       return implode('; ', $messages);
   }
}
