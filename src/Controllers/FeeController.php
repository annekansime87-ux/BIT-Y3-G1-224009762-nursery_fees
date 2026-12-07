<?php
namespace App\Controllers;

use App\Models\Fee;
use App\Models\Pupil;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\PdfFeeReport;
use App\Support\PdfReceipt;
use App\Support\View;

final class FeeController
{
    public function index(): void
    {
        View::render('fees/index', [
            'title' => 'Fees',
            'fees' => Fee::all(
                trim((string) ($_GET['q'] ?? '')),
                trim((string) ($_GET['status'] ?? ''))
            ),
            'success' => Flash::get('success'),
        ]);
    }

    public function form(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $fee = $id ? Fee::find($id) : null;
        if ($id && !$fee) {
            http_response_code(404);
            exit('Fee record not found');
        }

        View::render('fees/form', [
            'title' => $fee ? 'Edit fee' : 'New fee',
            'fee' => $fee,
            'pupils' => Pupil::all(),
            'errors' => Flash::get('errors') ?? [],
        ]);
        Flash::clearOld();
    }

    public function receipt(): void
    {
        $fee = $this->receiptFee();
        View::render('fees/receipt', [
            'title' => 'Payment receipt',
            'fee' => $fee,
            'issuedAt' => date('F j, Y g:i A'),
            'balance' => (float) $fee['amount_due'] - (float) $fee['amount_paid'],
        ]);
    }

    public function downloadReceipt(): void
    {
        $fee = $this->receiptFee();
        $pdf = PdfReceipt::create($fee);
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="little-steps-receipt-' . (int) $fee['fee_id'] . '.pdf"');
        header('Content-Length: ' . strlen($pdf));
        header('X-Content-Type-Options: nosniff');
        echo $pdf;
        exit;
    }

    public function report(): void
    {
        View::render('fees/report', [
            'title' => 'Payment report',
            'fees' => Fee::all(),
            'totals' => Fee::totals(),
            'generatedAt' => date('F j, Y g:i A'),
        ]);
    }

    public function reportPreview(): void
    {
        View::render('fees/report-preview', [
            'title' => 'Full payment report',
            'feeCount' => Fee::count(),
            'generatedAt' => date('F j, Y g:i A'),
        ]);
    }

    public function downloadReport(): void
    {
        $pdf = PdfFeeReport::create(Fee::all(), Fee::totals());
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="little-steps-payment-report-' . date('Y-m-d') . '.pdf"');
        header('Content-Length: ' . strlen($pdf));
        header('X-Content-Type-Options: nosniff');
        echo $pdf;
        exit;
    }

    public function viewReport(): void
    {
        $pdf = PdfFeeReport::create(Fee::all(), Fee::totals());
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="little-steps-payment-report-' . date('Y-m-d') . '.pdf"');
        header('Content-Length: ' . strlen($pdf));
        header('X-Content-Type-Options: nosniff');
        echo $pdf;
        exit;
    }

    public function save(): void
    {
        Csrf::requireToken();
        $id = (int) ($_POST['fee_id'] ?? 0);
        $data = [
            'pupil_id' => (int) ($_POST['pupil_id'] ?? 0),
            'term' => trim((string) ($_POST['term'] ?? '')),
            'amount_due' => (float) ($_POST['amount_due'] ?? 0),
            'amount_paid' => (float) ($_POST['amount_paid'] ?? 0),
            'status' => trim((string) ($_POST['status'] ?? 'Pending')),
        ];
        $errors = [];
        if ($data['pupil_id'] <= 0) $errors[] = 'Choose a pupil.';
        if ($data['term'] === '') $errors[] = 'Enter the term.';
        if ($data['amount_due'] < 0 || $data['amount_paid'] < 0) $errors[] = 'Amounts cannot be negative.';
        if (!in_array($data['status'], ['Pending', 'Partially Paid', 'Paid'], true)) $errors[] = 'Choose a valid status.';

        if ($errors) {
            $_SESSION['_old'] = $_POST;
            Flash::set('errors', $errors);
            header('Location: ' . View::url($id ? "/fees/edit?id={$id}" : '/fees/new'), true, 303);
            exit;
        }

        if ($id) {
            Fee::update($id, $data);
            Flash::set('success', 'Fee updated.');
        } else {
            Fee::create($data);
            Flash::set('success', 'Fee created.');
        }
        header('Location: ' . View::url('/fees'), true, 303);
    }

    public function delete(): void
    {
        Csrf::requireToken();
        Fee::delete((int) ($_POST['fee_id'] ?? 0));
        Flash::set('success', 'Fee deleted.');
        header('Location: ' . View::url('/fees'), true, 303);
    }

    private function receiptFee(): array
    {
        $id = (int) ($_GET['id'] ?? 0);
        $fee = $id > 0 ? Fee::findForReceipt($id) : null;
        if (!$fee) {
            http_response_code(404);
            header('Content-Type: text/plain; charset=utf-8');
            exit('Fee record not found.');
        }

        if ((float) $fee['amount_paid'] <= 0) {
            http_response_code(422);
            header('Content-Type: text/plain; charset=utf-8');
            exit('A receipt is available after a payment amount has been recorded.');
        }

        return $fee;
    }
}
