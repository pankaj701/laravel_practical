<?php

namespace App\Exports;

use App\Models\MockTest;
use App\Models\Question;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class QuestionExport implements FromCollection,WithHeadings,WithEvents
{
    protected $test_id;
    protected  $selects;
    protected  $row_count;
    protected  $column_count;

    public function __construct($test_id)
    {
        $this->test_id = $test_id;
        $selects=[  //selects should have column_name and options
            ['columns_name'=>'A','options'=>['Question','Image']],
            ['columns_name'=>'G','options'=>['A','B','C','D']],
        ];

        $this->selects=$selects;
        $this->row_count=50;//number of rows that will have the dropdown
        $this->column_count=7;//number of columns to be auto sized
    }


    /**
    * @return \Illuminate\Support\Collection
    */
    // public function view(): View
    // {
    //     $testObj = MockTest::with('questions')->findOrFail($this->test_id);
    //     return view('admin.exports.questions', [
    //         'testObj' => $testObj
    //     ]);
    // }


    public function collection(){

        $testObj = MockTest::with('questions')->findOrFail($this->test_id);
        $questions = $testObj->questions;

        $data = $questions->map(function ($question) {
            return [
                'Type' => $question->type,
                'Question' => $question->question,
                'Answer A' => $question->answer_a,
                'Answer B' => $question->answer_b,
                'Answer C' => $question->answer_c,
                'Answer D' => $question->answer_d,
                'Write Answer' =>$question->write_answer,
            ];
        });
        return $data;
    }


    public function headings(): array
    {
        return [
            'Type',
            'Question',
            'Answer A',
            'Answer B',
            'Answer C',
            'Answer D',
            'Write Answer',
        ];
    }


    public function registerEvents(): array
    {
        return [
            // handle by a closure.
            AfterSheet::class => function(AfterSheet $event) {
                $row_count = $this->row_count;
                $column_count = $this->column_count;
                foreach ($this->selects as $select){
                    $drop_column = $select['columns_name'];
                    $options = $select['options'];
                    // set dropdown list for first data row
                    $validation = $event->sheet->getCell("{$drop_column}2")->getDataValidation();
                    $validation->setType(DataValidation::TYPE_LIST );
                    $validation->setErrorStyle(DataValidation::STYLE_INFORMATION );
                    $validation->setAllowBlank(false);
                    $validation->setShowInputMessage(true);
                    $validation->setShowErrorMessage(true);
                    $validation->setShowDropDown(true);
                    $validation->setErrorTitle('Input error');
                    $validation->setError('Value is not in list.');
                    $validation->setPromptTitle('Pick from list');
                    $validation->setPrompt('Please pick a value from the drop-down list.');
                    $validation->setFormula1(sprintf('"%s"',implode(',',$options)));
                    // clone validation to remaining rows
                    for ($i = 3; $i <= $row_count; $i++) {
                        $event->sheet->getCell("{$drop_column}{$i}")->setDataValidation(clone $validation);
                    }
                    // set columns to autosize
                    for ($i = 1; $i <= $column_count; $i++) {
                        $column = Coordinate::stringFromColumnIndex($i);
                        $event->sheet->getColumnDimension($column)->setAutoSize(true);
                    }
                }

            },
        ];
    }

}
