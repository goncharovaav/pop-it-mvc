<?php

namespace Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Performance extends Model
{
   use HasFactory;

   public $timestamps = false;
   protected $table = 'performance';
   protected $fillable = [
       'student_id',
       'group_discipline_id',
       'grade',
       'date'
   ];

   public function student()
   {
       return $this->belongsTo(Student::class, 'student_id');
   }

   public function groupDiscipline()
   {
       return $this->belongsTo(GroupDiscipline::class, 'group_discipline_id');
   }
}
