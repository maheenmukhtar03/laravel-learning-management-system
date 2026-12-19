<?php

namespace App\Exports;
use App\Models\Forms;
use Illuminate\Support\Arr;
use App\Helpers\Helper;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

use Maatwebsite\Excel\Concerns\FromCollection;

class FormBuilderResponseExport implements FromCollection, WithHeadings
{
    
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $formBuilder;

    public function __construct($formBuilder)
    {
        $this->formBuilder = $formBuilder;
    }
    
    
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
       
        $formObject             = new Forms();
        $formBuilderId          = Arr::get($this->formBuilder, 'id');
        $formData               = $formObject->getFormDataByFormBuilderId($formBuilderId);

        $labels = Helper::getFormBuilderLabelByContent(Arr::get($this->formBuilder, 'content'));
       
        $data                   = array();
        if(!empty($formData))
        {
            foreach($formData as $formRow )
            {
                $column =array();
                if(!empty(Arr::get($formRow, 'form')))
                {
                    foreach($labels as $key=>$row )
                    {
                        if(!empty(Arr::get($formRow, 'form')[$key]))
                        {
                                $column[$key] = Arr::get($formRow, 'form')[$key];
                        }
                        else{
                            $column[$key] = '';
                        }
                    }
                }

                $data[] = $column;
            }
            
        }
                      
        return new Collection($data);
    }

    /**
     * Define the headings for the CSV file.
     *
     * @return array
     */
    public function headings(): array
    {
        $labels = Helper::getFormBuilderLabelByContent(Arr::get($this->formBuilder, 'content'));
     
        return $labels;
    }
}
