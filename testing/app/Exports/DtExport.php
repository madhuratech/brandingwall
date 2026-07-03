<?php

namespace App\Exports;

use Rap2hpoutre\FastExcel\FastExcel;

trait DtExport
{

    /**
     * Export results to Excel file.
     *
     * @return string|\Symfony\Component\HttpFoundation\BinaryFileResponse|\Symfony\Component\HttpFoundation\StreamedResponse
     *
     * @throws \Exception
     */
    public function excel()
    {
        set_time_limit(3600);
        
        $path = $this->getFilename().'.'.strtolower($this->excelWriter);

        $excelFile = $this->buildExcelFile();

        if ($excelFile instanceof FastExcel) {
            $callback = $this->fastExcelCallback ? $this->fastExcelCallback() : null;

            $response = $excelFile->download($path, $callback);
        }
        $response = $excelFile->download($path, $this->excelWriter);
        ob_end_clean();
        // @phpstan-ignore-next-line
        return $response;
    }
}