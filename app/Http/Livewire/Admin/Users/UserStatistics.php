<?php

namespace App\Http\Livewire\Admin\Users;

use App\Models\Book;
use App\Models\BookInformation;
use App\Models\BookInventar;
use App\Models\Debtor;
use App\Models\UserProfile;
use Livewire\Component;
use Carbon\Carbon;

class UserStatistics extends Component
{
    public $user_id;
    public $year;
    public $months;
    public $dataLoaded = false;

    public $statistics = [];

    public function mount($user_id, $year = null)
    {
        $this->user_id = $user_id;
        $this->year = $year ?? date('Y');
        $this->months = [
            1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',
            7=>'Jul',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'
        ];
    }

    public function loadStatistics()
    {
        // faqat tugma bosilgandan keyin yuklanadi
        $this->dataLoaded = true;

        foreach ($this->months as $k => $month) {
            $from = $this->year . '-' . $k;
            $startMonth = Carbon::createFromFormat('Y-m', $from)->startOfMonth();
            $endMonth = Carbon::createFromFormat('Y-m', $from)->endOfMonth();

            $this->statistics[$k] = [
                'book' => Book::GetCountBookByUserByMonth($this->user_id, $this->year, $k),
                'info' => BookInformation::GetCountBookInformationByUserByMonth($this->user_id, $this->year, $k),
                'copy' => BookInventar::GetCountBookCopyByUserByMonth($this->user_id, $this->year, $k),
                'given' => Debtor::GetCountBookByUserByTwoMonth($this->user_id, $startMonth, $endMonth, Debtor::$GIVEN),
                'taken' => Debtor::GetCountBookByUserByTwoMonth($this->user_id, $startMonth, $endMonth, Debtor::$TAKEN),
                'users' => UserProfile::GetCountUsersByUserByTwoMonth($this->user_id, $startMonth, $endMonth),
            ];
        }
    }

    public function render()
    {
        return view('livewire.admin.users.user-statistics');
    }
}
