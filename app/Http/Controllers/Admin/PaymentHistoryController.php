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
    Company,
    State,
    LeadCost
};


class PaymentHistoryController extends Controller
{
    public function index()
    {
        $data = DB::table('payment_master as pm')->leftjoin('companies as c','c.id','=','pm.client_id')
                ->leftjoin('lead_costs as lc','lc.client_id','=','pm.client_id')
                ->select('c.company_name','pm.*','lc.commission_amt')->orderby('pm.id','desc')->get();
        
        return view('admin.payment_history.index',['datas' => $data]);
    }
    public static function totalLeads($id){
        
        return DB::table('flash_sale_booked')->where('brand_id',$id)->count();
    }
    public function create()
    {       
        $companyList = Company::dropdown();

        return view('admin.payment_history.create', [ 'companyList' => $companyList]);
    }
    public function save_payment(Request $request)
    {
        //check if flash sale is already
        $flash_sale_count = DB::table('flash_sale_booked')->where('brand_id',$request->client_id)->count();
        if(DB::table('payment_history')->where('client_id',$request->client_id)->whereDate('paid_date', '=',$request->payment_date)->count()== 0 && $flash_sale_count > 0){
            $model = DB::table('payment_history')->insert([
                     'client_id'      => $request->client_id ,
                     'paid_amount'    => $request->received_amount, 
                     'paid_date'      => $request->payment_date, 
                     'payment_mode'   => $request->payment_mode                    
                    ]);

            if($model){
                    return redirect('/admin/payment_history')->with('success', 'Payment Data has been Created'); 
            }
        }else{
            return redirect('/admin/payment_history')->with('error', 'Record Already Exists/No Flash Sale Found'); 
        }
            

    }    

    public function export_payment_history_report(Request $request){
        ob_end_clean();
        $result = []; //
        if($request->brand_id == 'all') {
            $result = DB::table('payment_history as ph')->leftjoin('companies as c','c.id','=','ph.client_id')
                        ->whereBetween('ph.paid_date',[$request->from_date,$request->to_date])
                        ->select('ph.*','c.company_name')
                        ->get();
                       
            if(count($result) > 0){
                $spreadsheet = new Spreadsheet();                   
                $sheet       = $spreadsheet->getActiveSheet();
                    $sheet->setCellValue('A1', 'Client Name');
                    $sheet->setCellValue('B1', 'Paid Amount');
                    $sheet->setCellValue('C1', 'Paid Date');
                    $sheet->setCellValue('D1', 'Payment Mode');
                $rows = 2;
                foreach($result as $empDetails){
                    $sheet->setCellValue('A' . $rows, $empDetails->company_name);
                    $sheet->setCellValue('B' . $rows, $empDetails->paid_amount);
                    $sheet->setCellValue('C' . $rows, $empDetails->paid_date);
                    $sheet->setCellValue('D' . $rows, $empDetails->payment_mode);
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
            $result = DB::table('payment_history as ph')->leftjoin('companies as c','c.id','=','ph.client_id')
                    ->where('ph.client_id',$request->brand_id)
                    ->whereBetween('ph.paid_date',[$request->from_date,$request->to_date])->get();
                if(count($result) > 0){
                    $spreadsheet = new Spreadsheet();                   
                    $sheet       = $spreadsheet->getActiveSheet();
                    $sheet->setCellValue('A1', 'Client Name');
                    $sheet->setCellValue('B1', 'Paid Amount');
                    $sheet->setCellValue('C1', 'Paid Date');
                    $sheet->setCellValue('D1', 'Payment Mode');
                    $rows = 2;
                    foreach($result as $empDetails){
                        $sheet->setCellValue('A' . $rows, $empDetails->company_name);
                        $sheet->setCellValue('B' . $rows, $empDetails->paid_amount);
                        $sheet->setCellValue('C' . $rows, $empDetails->paid_date);
                        $sheet->setCellValue('D' . $rows, $empDetails->payment_mode);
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
    
