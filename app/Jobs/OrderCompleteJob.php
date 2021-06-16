<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Barryvdh\DomPDF\Facade as PDF;
//use PDF;
use Illuminate\Queue\SerializesModels;

class OrderCompleteJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;
    protected $email;
    protected $template_name;
    protected $subject;
    protected $pdf;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data, $email, $template_name, $subject, $pdf)
    {
        $this->data = $data;
        $this->email = $email;
        $this->template_name = $template_name;
        $this->subject = $subject;
        $this->pdf = $pdf;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $getOrderDtls = $this->pdf;
        $pdf = PDF::loadView('order.pdf.invoice', compact('getOrderDtls'));
        $order_no = str_pad($this->data['order_id'], 6, "0", STR_PAD_LEFT);
        $path = public_path('pdf/invoice_pdf/');
//        $path = url('pdf/invoice_pdf/');
        $fileName =  $order_no . '.' . 'pdf' ;
        $pdf->save($path . $fileName);
//        $pdf->download($path . '/' . $fileName);
        $pdf_file_path = $path . $fileName;
        \Mail::send($this->template_name, $this->data, function($message) use($pdf_file_path) {
            $message->to($this->email)->subject($this->subject)->attach($pdf_file_path, [
                'as' => 'invoice.pdf',
                'mime' => 'application/pdf',
            ]);
        });
    }
}
