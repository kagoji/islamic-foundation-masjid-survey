<?php

namespace App\Exports;

use App\Model\MasjidProfile;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class MasjidQuestionAnswerExport implements FromView
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function __construct($data) {
        $this->data = $data;
    }

    public function view(): View
    {
        return view('reports.excel.filter-question-answer-excel-report',['all_masjid_list'=>$this->data]);
    }
}
