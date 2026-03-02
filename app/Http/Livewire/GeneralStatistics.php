<?php

namespace App\Http\Livewire;

use App\Http\Livewire\Admin\Crud\Group;
use App\Models\Chair;
use App\Models\Debtor;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\ReferenceGender;
use Livewire\Component;

class GeneralStatistics extends Component
{
    public $from_date;
    public $to_date;
    public $stats = [];
    public $faculties = [];
    public $chairs = [];
    public $groups = [];
    public $genders = [];
    public $departments = [];

    public array $faculty_id = [];
    public $chair_id = [];
    public $group_id = [];
    public $gender_id = [];
    public $department_id = [];
    protected $listeners = ['facultyChanged'];

    public function mount()
    {
        $this->from_date = now()->startOfMonth()->toDateString();
        $this->to_date = now()->endOfMonth()->toDateString();
        $this->faculties = Faculty::active()->translatedIn(app()->getLocale())->listsTranslations('title')->pluck('title', 'id');

        //        $this->chairs = Chair::orderBy('name')->get();
//        $this->groups = Group::orderBy('name')->get();
//        $this->genders = ReferenceGender::orderBy('name')->get();
//        $this->departments = Department::orderBy('name')->get();

        $this->calculateStats();
    }

    public function facultyChanged($values)
    {
        $this->faculty_id = $values;
        logger('Updated via Select2', $values);
    }

    public function updated($field)
    {
        $this->calculateStats();
    }

    public function calculateStats()
    {
        $query = Debtor::whereBetween('taken_time', [
            $this->from_date . ' 00:00:00',
            $this->to_date . ' 23:59:59'
        ]);

        $this->stats = [
            'total_taken'   => (clone $query)->count(),
            'returned'      => (clone $query)->whereNotNull('returned_time')->count(),
            'not_returned'  => (clone $query)->whereNull('returned_time')->count(),
            'overdue'       => (clone $query)
                ->whereNull('returned_time')
                ->where('return_time', '<', now())
                ->count(),
            'prolonged'     => (clone $query)->where('count_prolong', '>', 0)->count(),
        ];
    }

    public function exportExcel()
    {
        dd("export to excel");
//        return Excel::download(
//            new DebtorStatisticsExport(
//                $this->from_date,
//                $this->to_date,
//                $this->stats
//            ),
//            "statistics_{$this->from_date}_{$this->to_date}.xlsx"
//        );
    }

    public function render()
    {
        return view('livewire.general-statistics');
    }
}
