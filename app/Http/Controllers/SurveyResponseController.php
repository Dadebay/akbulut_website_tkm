<?php

namespace App\Http\Controllers;

use App\Models\SurveyAnswer;
use App\Models\SurveyCampaign;
use App\Models\SurveyQuestion;
use App\Models\SurveyResponse;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SurveyResponseController extends Controller
{
    public function index(SurveyCampaign $surveyCampaign)
    {
        $responses = SurveyResponse::with('answers.question')
            ->where('survey_campaign_id', $surveyCampaign->id)
            ->orderByDesc('created_at')
            ->paginate(15);

        $stats = $this->buildStats($surveyCampaign);

        return view('admin.survey.responses.index', compact('surveyCampaign', 'responses', 'stats'));
    }

    public function destroy(SurveyResponse $surveyResponse)
    {
        $campaignId = $surveyResponse->survey_campaign_id;

        $surveyResponse->delete();

        return redirect()->route('survey-responses.index', $campaignId)->with('success', 'Jogap pozuldy');
    }

    public function export(SurveyCampaign $surveyCampaign): StreamedResponse
    {
        $questions = $surveyCampaign->questions()->ordered()->get();

        $responses = SurveyResponse::with('answers')
            ->where('survey_campaign_id', $surveyCampaign->id)
            ->orderBy('created_at')
            ->get();

        $stats = $this->buildStats($surveyCampaign);

        $filename = 'anket-' . str_replace(' ', '-', mb_strtolower($surveyCampaign->name)) . '-' . now()->format('Y-m-d') . '.xlsx';

        $spreadsheet = new Spreadsheet();

        // ---------- Sheet 1: Jogaplar ----------
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Jogaplar');

        $header = ['Jogap ID', 'Wagt'];
        foreach ($questions as $question) {
            $header[] = $question->question_tk;
        }
        $sheet->fromArray($header, null, 'A1');

        $lastCol = $sheet->getHighestColumn();
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 12],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F3864']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CCCCCC']]],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->freezePane('A2');

        $rowIndex = 2;
        foreach ($responses as $response) {
            $col = 1;
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($col++) . $rowIndex, $response->id);
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($col++) . $rowIndex, $response->created_at->format('d.m.Y H:i'));

            foreach ($questions as $question) {
                $answer = $response->answers->firstWhere('survey_question_id', $question->id);
                $colLetter = Coordinate::stringFromColumnIndex($col);

                if (!$answer) {
                    $sheet->setCellValue("{$colLetter}{$rowIndex}", '');
                    $col++;
                    continue;
                }

                if (in_array($question->type, ['yes_no', 'yes_no_text'])) {
                    $label = $answer->choice === 'evet' ? 'Gowy' : ($answer->choice === 'hayir' ? 'Erbet' : '');
                    $value = $answer->note ? "{$label} ({$answer->note})" : $label;
                    $sheet->setCellValue("{$colLetter}{$rowIndex}", $value);

                    $bg = $answer->choice === 'evet' ? 'C6EFCE' : ($answer->choice === 'hayir' ? 'FFC7CE' : null);
                    $fontColor = $answer->choice === 'evet' ? '006100' : ($answer->choice === 'hayir' ? '9C0006' : null);

                    if ($bg) {
                        $sheet->getStyle("{$colLetter}{$rowIndex}")->applyFromArray([
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
                            'font' => ['color' => ['rgb' => $fontColor], 'bold' => true],
                        ]);
                    }
                } else {
                    $sheet->setCellValue("{$colLetter}{$rowIndex}", $answer->answer);
                }

                $col++;
            }

            $rowIndex++;
        }

        $lastRow = $rowIndex - 1;
        if ($lastRow >= 2) {
            $sheet->getStyle("A2:{$lastCol}{$lastRow}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'DDDDDD']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            ]);

            for ($i = 2; $i <= $lastRow; $i++) {
                if ($i % 2 === 0) {
                    $sheet->getStyle("A{$i}:{$lastCol}{$i}")->applyFromArray([
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F2F5FA']],
                    ]);
                }
            }
        }

        foreach ($sheet->getColumnIterator() as $column) {
            $sheet->getColumnDimension($column->getColumnIndex())->setAutoSize(true);
        }
        $sheet->getColumnDimension('B')->setAutoSize(false);
        $sheet->getColumnDimension('B')->setWidth(18);

        // ---------- Sheet 2: Netijeler (stats + chart) ----------
        $statsSheet = $spreadsheet->createSheet();
        $statsSheet->setTitle('Netijeler');

        $statsHeader = ['Sorag', 'Jemi jogap', 'Gowy san', 'Erbet san', 'Gowy %', 'Erbet %'];
        $statsSheet->fromArray($statsHeader, null, 'A1');
        $statsSheet->getStyle('A1:F1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F3864']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'wrapText' => true],
        ]);
        $statsSheet->getRowDimension(1)->setRowHeight(24);

        $r = 2;
        foreach ($stats as $stat) {
            $statsSheet->fromArray([
                $stat['question'],
                $stat['total'],
                $stat['yes'],
                $stat['no'],
                $stat['yes_pct'] / 100,
                $stat['no_pct'] / 100,
            ], null, "A{$r}");
            $statsSheet->getStyle("E{$r}:F{$r}")->getNumberFormat()->setFormatCode('0%');
            $r++;
        }
        $lastStatsRow = $r - 1;

        if ($lastStatsRow >= 2) {
            $statsSheet->getStyle("A2:F{$lastStatsRow}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'DDDDDD']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            ]);

            $dataSeriesLabels = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Netijeler!$E$1', null, 1),
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Netijeler!$F$1', null, 1),
            ];
            $dataSeriesCategories = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, "Netijeler!\$A\$2:\$A\${$lastStatsRow}", null, $lastStatsRow - 1),
            ];
            $dataSeriesValues = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, "Netijeler!\$E\$2:\$E\${$lastStatsRow}", null, $lastStatsRow - 1),
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, "Netijeler!\$F\$2:\$F\${$lastStatsRow}", null, $lastStatsRow - 1),
            ];

            $series = new DataSeries(
                DataSeries::TYPE_BARCHART,
                DataSeries::GROUPING_CLUSTERED,
                range(0, count($dataSeriesValues) - 1),
                $dataSeriesLabels,
                $dataSeriesCategories,
                $dataSeriesValues
            );
            $series->setPlotDirection(DataSeries::DIRECTION_COL);

            $plotArea = new PlotArea(null, [$series]);
            $legend = new Legend(Legend::POSITION_BOTTOM, null, false);
            $title = new Title('Sorag boyunca Gowy / Erbet %');

            $chart = new Chart('netijelerChart', $title, $legend, $plotArea);
            $chart->setTopLeftPosition('H2');
            $chart->setBottomRightPosition('R25');

            $statsSheet->addChart($chart);
        }

        foreach ($statsSheet->getColumnIterator('A', 'D') as $column) {
            $statsSheet->getColumnDimension($column->getColumnIndex())->setAutoSize(true);
        }
        $statsSheet->getColumnDimension('A')->setWidth(45);

        $spreadsheet->setActiveSheetIndex(0);

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->setIncludeCharts(true);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function buildStats(SurveyCampaign $surveyCampaign)
    {
        return SurveyQuestion::where('survey_campaign_id', $surveyCampaign->id)
            ->ordered()
            ->whereIn('type', ['yes_no', 'yes_no_text'])
            ->get()
            ->map(function (SurveyQuestion $question) use ($surveyCampaign) {
                $answers = SurveyAnswer::where('survey_question_id', $question->id)
                    ->whereHas('response', fn ($q) => $q->where('survey_campaign_id', $surveyCampaign->id))
                    ->get();

                $yes = $answers->filter(fn (SurveyAnswer $a) => $a->choice === 'evet')->count();
                $no = $answers->filter(fn (SurveyAnswer $a) => $a->choice === 'hayir')->count();
                $total = $yes + $no;

                return [
                    'question' => $question->question_tk,
                    'total' => $total,
                    'yes' => $yes,
                    'no' => $no,
                    'yes_pct' => $total ? round($yes / $total * 100) : 0,
                    'no_pct' => $total ? round($no / $total * 100) : 0,
                ];
            });
    }
}
