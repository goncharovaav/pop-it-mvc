<?php

namespace Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupDiscipline extends Model
{
   use HasFactory;

   public $timestamps = false;
   protected $table = 'group_discipline';
   protected $fillable = [
       'group_id',
       'discipline_id',
       'course',
       'semester',
       'total_hours',
       'control_type'
   ];

   public function group()
   {
       return $this->belongsTo(Group::class, 'group_id');
   }

   public function discipline()
   {
       return $this->belongsTo(Discipline::class, 'discipline_id');
   }
}
