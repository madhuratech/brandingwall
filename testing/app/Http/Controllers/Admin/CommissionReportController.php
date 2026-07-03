<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CustomerRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
Use DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use App\Models\{
    Company
};


class CommissionReportController extends Controller
{
    public function index()
    {
        $companyList = Company::dropdown();
        
       return view('admin.commission_report.index',['companyList' => $companyList]);
    }
   
    public function export_commission_report(Request $request)
    {
        ob_end_clean();
        $result = []; //
        if($request->brand_id == 'all') {
            $result = DB::table('flash_sale_booked as fb')->leftjoin('lead_costs as lc','lc.client_id','=','fb.brand_id')
                        ->whereBetween('fb.updated_at',[$request->from_date,$request->to_date])->get();
            if(count($result) > 0){
                $spreadsheet = new Spreadsheet();                   
                $sheet       = $spreadsheet->getActiveSheet();
                    $sheet->setCellValue('A1', 'Client Name');
                    $sheet->setCellValue('B1', 'Order ID');
                    $sheet->setCellValue('C1', 'FlashSale ID');
                    $sheet->setCellValue('D1', 'Customer Name');
                    $sheet->setCellValue('E1', 'Customer Phone Number');
                $rows = 2;
                foreach($result as $empDetails){
                    $sheet->setCellValue('A' . $rows, $empDetails->client_name);
                    $sheet->setCellValue('B' . $rows, $empDetails->order_id);
                    $sheet->setCellValue('C' . $rows, $empDetails->sale_id);
                    $sheet->setCellValue('D' . $rows, $empDetails->name);
                    $sheet->setCellValue('E' . $rows, $empDetails->whatsapp_no);
                    $rows++;
                }
               
                $writer = new Xlsx($spreadsheet);
                $fileName = 'Lead_commission_report' . date('Y-m-d_H-i-s') . '.xlsx';
                header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
                header("Content-Disposition: attachment;filename=\"$fileName\"");
                $writer->save("php://output");
                return redirect('/admin/commission_report')->with('success','Report Created Successfully');
            }else{
                return redirect('/admin/commission_report')->with('error','No Data Available');
            }
                   
        }else{
            $result = DB::table('flash_sale_booked as fb')->leftjoin('lead_costs as lc','lc.client_id','=','fb.brand_id')
                    ->where('fb.brand_id',$request->brand_id)
                    ->whereBetween('fb.updated_at',[$request->from_date,$request->to_date])->get();
                if(count($result) > 0){
                    $spreadsheet = new Spreadsheet();                   
                    $sheet       = $spreadsheet->getActiveSheet();
                    $sheet->setCellValue('A1', 'Client Name');
                    $sheet->setCellValue('B1', 'Order ID');
                    $sheet->setCellValue('C1', 'FlashSale ID');
                    $sheet->setCellValue('D1', 'Customer Name');
                    $sheet->setCellValue('E1', 'Customer Phone Number');
                    $rows = 2;
                    foreach($result as $empDetails){
                        $sheet->setCellValue('A' . $rows, $empDetails->client_name);
                        $sheet->setCellValue('B' . $rows, $empDetails->order_id);
                        $sheet->setCellValue('C' . $rows, $empDetails->sale_id);
                        $sheet->setCellValue('D' . $rows, $empDetails->name);
                        $sheet->setCellValue('E' . $rows, $empDetails->whatsapp_no);
                        $rows++;
                    }
                
                    $writer = new Xlsx($spreadsheet);
                    $fileName = 'Lead_commission_report' . date('Y-m-d_H-i-s') . '.xlsx';
                    header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
                    header("Content-Disposition: attachment;filename=\"$fileName\"");
                    $writer->save("php://output");
                    return redirect('/admin/commission_report')->with('success','Report Created Successfully');
                }else{
                    return redirect('/admin/commission_report')->with('error','No Data Available');
                }
        }
    }
   
}
    
