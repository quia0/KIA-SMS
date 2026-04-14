<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    protected $fillable = [
        'name','description','provider','amount',
        'min_gpa','course_requirement','slots',
        'deadline','status','requirements_notes',
    ];
    protected $casts = ['deadline' => 'date'];

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function isOpen()
    {
        return $this->status === 'open' && $this->deadline->isFuture();
    }

    public function remainingSlots()
    {
        $taken = $this->applications()->where('status','!=','rejected')->count();
        return max(0, $this->slots - $taken);
    }
}