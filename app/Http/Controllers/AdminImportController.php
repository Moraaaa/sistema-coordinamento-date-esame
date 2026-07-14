<?php

namespace App\Http\Controllers;

use App\Services\ExcelImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;
use Illuminate\View\View;

class AdminImportController extends Controller
{
    public function index(): View
    {
        return view('admin.importazione.index');
    }

    public function import(
        Request $request,
        ExcelImportService $service
    ): RedirectResponse {
        $dati = $request->validate(
            [
                'file_excel' => [
                    'required',
                    'file',
                    'mimes:xlsx',
                    'max:5120',
                ],
            ],
            [
                'file_excel.required' =>
                    'Seleziona un file Excel.',
                'file_excel.file' =>
                    'Il file caricato non è valido.',
                'file_excel.mimes' =>
                    'È consentito esclusivamente il formato .xlsx.',
                'file_excel.max' =>
                    'Il file non può superare 5 MB.',
            ]
        );

        try {
            $risultato = $service->importa(
                $dati['file_excel']->getPathname()
            );

            return redirect()
                ->route('admin.importazione.index')
                ->with(
                    'success',
                    'Importazione completata correttamente.'
                )
                ->with('import_result', $risultato);
        } catch (ValidationException $eccezione) {
            throw $eccezione;
        } catch (RuntimeException $eccezione) {
            Log::warning(
                'Importazione Excel non completata',
                [
                    'messaggio' => $eccezione->getMessage(),
                ]
            );

            return back()
                ->withErrors([
                    'file_excel' => $eccezione->getMessage(),
                ]);
        } catch (Throwable $eccezione) {
            report($eccezione);

            return back()
                ->withErrors([
                    'file_excel' =>
                        'Si è verificato un errore durante '
                        . 'l’importazione del file.',
                ]);
        }
    }

    public function template(): BinaryFileResponse
    {
        $percorso = public_path(
            'modelli/modello_importazione_configurazione.xlsx'
        );

        abort_unless(
            is_file($percorso),
            404,
            'Modello Excel non trovato.'
        );

        return response()->download(
            $percorso,
            'modello_importazione_configurazione.xlsx'
        );
    }
}
