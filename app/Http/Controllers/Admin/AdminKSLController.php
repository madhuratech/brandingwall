<?php
namespace App\Http\Controllers\Admin;
use App\Models\KslRegistration;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Admin\StoreBannerRequest;
use App\Http\Requests\Admin\UpdateBannerRequest;
use Illuminate\Http\Request;
use DB;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
class AdminKSLController extends Controller
{
    public function index()
    {
        $bookings = DB::table('ksl_registrations')->latest()->paginate(10);
        
        return view('admin.ksl_registrations.index', compact('bookings'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validStatuses = ['lead', 'pending', 'converted', 'not interested'];
        
        $request->validate([
            'status' => ['required', Rule::in($validStatuses)]
        ]);

        $registration = KslRegistration::findOrFail($id);
        $registration->status = $request->status;
        $registration->save();

        return response()->json(['success' => true]);
    }
    public function destroy($id)
    {
        try {
            $registration = KslRegistration::findOrFail($id);
            $registration->delete();
            
            return redirect()->back()
                ->with('success', 'Registration deleted successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting registration: ' . $e->getMessage());
        }
    }
    public function show(Request $request) {
        $status = $request->input('status');
        $format = $request->input('format', 'xlsx');
        
        // Query builder
        $query = KslRegistration::query();
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $registrations = $query->get();
    
        // Filename
        $fileName = 'ksl_registrations_'.($status ?: 'all').'_'.date('Y-m-d') . '.xlsx';
        return $this->exportExcel($registrations, $fileName);
    }

    protected function exportExcel($data, $fileName) {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Headers
        $sheet->fromArray([
            ['#', 'Name', 'Email', 'Phone', 'Location', 'Category', 'Status']
        ], null, 'A1');
        
        // Data
        foreach ($data as $key => $item) {
            $sheet->fromArray([
                $key + 1,
                $item->name,
                $item->email ?? 'N/A',
                $item->phone,
                $item->location,
                $item->category,
                ucfirst($item->status)
            ], null, 'A'.($key + 2));
        }
        
        // Auto-size columns
        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        $writer = new Xlsx($spreadsheet);
        
        // Clear any previous output
        if (ob_get_length()) ob_end_clean();
        
        // Set headers
        header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
        header("Content-Disposition: attachment;filename=\"$fileName\"");
        header("Cache-Control: max-age=0");
        
        // Output the file
        $writer->save("php://output");
        exit; // Important to prevent any further output
    }

   
}