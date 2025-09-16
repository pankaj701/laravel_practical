<?php
namespace App\Imports;

use App\Models\MockTest;
use App\Models\Question;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Facades\Log;

class QuestionImport implements ToCollection
{
    protected $test_id;
    public $importErrors = [];

    public function __construct($test_id)
    {
        $this->test_id = $test_id;

    }

    public function collection(Collection $rows)
    {
        // Skip the first row (header row) - assuming it contains column names
        $rows = $rows->slice(1);

        $testObj = MockTest::findOrFail($this->test_id);

        $importErrors = []; // Array to store validation errors


        foreach ($rows as $index => $row) {

            $type = $row[0];
            $question = $row[1];
            $answerA = $row[2];
            $answerB = $row[3];
            $answerC = $row[4];
            $answerD = $row[5];
            $writeAnswer = $row[6];

            if ($type === null) {
                continue;
            }
            // Define validation rules based on $type ('Question' or 'Image')
            $rules = [
                'type' => 'required|in:Question,Image',
                'question' => 'required_if:type,Question',
                'answerA' => 'required_if:type,Question',
                'answerB' => 'required_if:type,Question',
                'answerC' => 'required_if:type,Question',
                'answerD' => 'required_if:type,Question',
                'writeAnswer' => 'required', // 'writeAnswer' is required only for 'Question' type
            ];

            // Validate the row data against defined rules
            $validator = Validator::make([
                'type' => $type,
                'question' => $question,
                'answerA' => $answerA,
                'answerB' => $answerB,
                'answerC' => $answerC,
                'answerD' => $answerD,
                'writeAnswer' => $writeAnswer,
            ], $rules);

            // Check if validation fails for the current row
            if ($validator->fails()) {
                // Get the validation errors
                $errors = $validator->errors()->all();
                // Log errors
                Log::error('Validation failed for row', [ 'row_index' => $index + 1, 'row_data' => $row, 'errors' => $errors]);

                // Store errors for this row
                $this->importErrors[] = [
                    'row_index' => $index + 1,
                    'row' => $row,
                    'errors' => $validator->errors()->all(),
                ];



                continue; // Skip processing this row if validation fails
            }

            // Proceed with creating or updating the Question based on the validated data
            $questionObj = Question::updateOrCreate(
                ['test_id' => $testObj->id, 'question' => $question],
                [
                    'course_id' => $testObj->course_id,
                    'subcourse_id' => $testObj->subcourse_id,
                    'category_id' => $testObj->category_id,
                    'subcategory_id' => $testObj->subcategory_id,
                    // 'topic_id' => $testObj->topic_id,
                    'mock_test_category_id' => $testObj->mock_test_category_id,
                    'type' => $type,
                    'question' => $question,
                    'answer_a' => $answerA,
                    'answer_b' => $answerB,
                    'answer_c' => $answerC,
                    'answer_d' => $answerD,
                    'write_answer' => $writeAnswer,
                    'status' => 1,
                ]
            );
        }


    }


}
