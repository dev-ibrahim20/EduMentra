<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'comment', 'system_type', 'image_path'])]
class CustomerReview extends Model {}
