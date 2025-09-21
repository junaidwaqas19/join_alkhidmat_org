<?php

namespace App\Exports;

use App\Models\User;
use App\Models\Skill;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;

use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Shared\Font;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;


use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;

use Carbon\Carbon;



  class ExportUser  /*extends   \PhpOffice\PhpSpreadsheet\Cell\StringValueBinder*/  implements  FromView //, WithCustomValueBinder, FromCollection, WithMapping, WithHeadings, WithColumnFormatting
 {
    use Exportable;
    /**
    * @return \Illuminate\Support\Collection
    */

    public function view():view
        {

        //   return User::all();
         return view('backend.ExportData.volunteerXlsOrCsv',[
                            'users' => User::all(),
            ]);
        }
    public function map($user):array
        {
            $input  = $user->dob;
            $format = 'Y-m-d';


            return [
                //data yang dari kolom tabel database yang akan diambil
                $user->volunteer_name,
                $user->father_name,
                // Date::PHPToExcel($user->dob),
                // Date::excelToDateTimeObject((int) $user->dob),
                Carbon::createFromFormat($format, $input)->format('d-m-Y'),
                $user->mobile_no,
                $user->cnic_no,
                $user->email,
                $this->volunteerSkills($user),
                isset($user->volunteerEducation->degree_name)?$user->volunteerEducation->degree_name: '',
                isset($user->volunteerExperiance->job_field)?$user->volunteerExperiance->job_field:'No Expericance',
                isset($user->volunteerExperiance->experiance)?$user->volunteerExperiance->experiance:'No Expericance',
                $user->facebook_link,
                $user->twiiter_link,
                $user->linkdein_link,
                $user->IP_Address,
                $user->Status,

            ];
        }
    public function headings():array
        {
            return [
                //pastikan urut dan jumlahnya sesuai dengan yang ada di mapping-data atau table di database
                'Name',
                'FatherName',
                'DOB',
                'Mobile No',
                'Cnic No',
                'email',
                'Apply_Skills',
                'Education',
                'Professional Field',
                'Job Expericance',
                'Facebook Link',
                'Twtitter Link',
                'Instagram Link',
                'Linkedin Link',
                'Status',

            ];


        }


    public function columnFormats(): array
     {
        return [
            'C' =>  'd-mmm-yy',
            'D' => '###-###-#######',
            'E' => '#####-#######-#',
        ];
     }

     public function registerEvents(): array
{
    return [
        AfterSheet::class    => function(AfterSheet $event) {
            // All headers - set font size to 14
            $cellRange = 'A1:W1';
            $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(14);
            // Apply array of styles to B2:G8 cell range
            $styleArray = [
                'borders' => [
                    'outline' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
                        'color' => ['argb' => 'FFFF0000'],
                    ]
                ]
            ];
            $event->sheet->getDelegate()->getStyle('B2:G8')->applyFromArray($styleArray);
            // Set first row to height 20
            $event->sheet->getDelegate()->getRowDimension(1)->setRowHeight(20);
            // Set A1:D4 range to wrap text in cells
            $event->sheet->getDelegate()->getStyle('A1:D4')
                ->getAlignment()->setWrapText(true);
        },
    ];
}

    public function volunteerSkills(User $user){

            $skill_name="";
            $skills = Skill::all();
         foreach ($skills as $skill){
               if ($user->hasUser($skill->id)){
                $skill_name.= $skill->skills_name.',' ;
               }

            }
            return $skill_name;
     }


    }
