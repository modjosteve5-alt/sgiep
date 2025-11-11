<?php
// private/class/BankStatementImporter.php
// Classe utilitaire pour extraire le texte d'un PDF et en produire un JSON heuristique
// Préfère smalot/pdfparser si installé. Sinon utilise pdftotext (poppler) en fallback.

use Smalot\PdfParser\Parser;

class BankStatementImporter {
    protected $db;
    public function __construct(PDO $db = null){ $this->db = $db; }

    public function pdfToText($filePath) {
        if (class_exists('Smalot\\PdfParser\\Parser')) {
            $parser = new Parser();
            $pdf = $parser->parseFile($filePath);
            return $pdf->getText();
        } else {
            // Fallback: pdftotext (doit être installé sur le serveur)
            $tmp = tempnam(sys_get_temp_dir(), 'pdftxt');
            $cmd = "pdftotext -layout " . escapeshellarg($filePath) . " " . escapeshellarg($tmp);
            @exec($cmd, $output, $r);
            if ($r === 0 && file_exists($tmp)) {
                $text = file_get_contents($tmp);
                @unlink($tmp);
                return $text;
            }
        }
        return false;
    }

    public function parseBankTextToJSON($text) {
        $lines = preg_split('/\r\n|\r|\n/', $text);
        $items = [];
        foreach ($lines as $line) {
            // Regex simple pour extraire date et montant (heuristique)
            if (preg_match('/(\d{1,2}[\/\-]\d{1,2}(?:[\/\-]\d{2,4})?).{0,60}(-?\d{1,3}(?:[.,]\d{2}))/u',$line,$m)) {
                $items[] = ['raw'=>trim($line),'date'=>$m[1],'amount'=>str_replace(',','.',$m[2])];
            }
        }
        return json_encode(['items'=>$items], JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE);
    }

    public function importPdf($filePath) {
        $text = $this->pdfToText($filePath);
        if (!$text) return ['error'=>'Could not extract text from PDF (install smalot/pdfparser via composer or pdftotext)'];
        $json = $this->parseBankTextToJSON($text);
        return ['ok'=>true,'json'=>$json];
    }
}
