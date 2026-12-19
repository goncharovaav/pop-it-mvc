<?php

namespace Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
   use HasFactory;

   public $timestamps = false;
   protected $fillable = [
       'last_name',
       'first_name',
       'middle_name',
       'gender',
       'birth_date',
       'address',
       'photo',
       'group_id'
   ];

   public function group()
   {
       return $this->belongsTo(Group::class, 'group_id');
   }
}
