<?php
/**
 * Properties Lexicon Entries for FormIt2PDF
 *
 * @package formit2pdf
 * @subpackage lexicon
 */
$_lang['area_pdf'] = 'PDF';
$_lang['formit2pdf.formit2pdf.pdfAuthor'] = 'Autor der PDF-Datei';
$_lang['formit2pdf.formit2pdf.pdfCreator'] = 'Ersteller der PDF-Datei';
$_lang['formit2pdf.formit2pdf.pdfCustomFonts'] = 'JSON-kodiertes Objekt mit benutzerdefinierten Schriftarten, siehe <a href="https://mpdf.github.io/fonts-languages/fonts-in-mpdf-7-x.html#example">Fonts</a> in der mPDF-Dokumentation für das Array-Format. Bitte kopieren Sie die Schriftdateien in den Ordner, auf den in der Snippet-Eigenschaft <code>pdfCustomFontsFolder</code> oder in der Systemeinstellung <code>formit2pdf.customFontsFolder</code> verwiesen wird.';
$_lang['formit2pdf.formit2pdf.pdfCustomFontsFolder'] = 'Pfad zum Ordner mit den benutzerdefinierten Schriftarten. Wenn der Pfad nicht festgelegt oder verfügbar ist, wird die Snippet-Eigenschaft <code>pdfCustomFonts</code> oder die Systemeinstellung <code>formit2pdf.customFonts</code> nicht verwendet. Die Platzhalter {core_path}, {base_path} und {assets_path} können in dieser Snippet-Eigenschaft verwendet werden.';
$_lang['formit2pdf.formit2pdf.pdfDebug'] = 'Schreibt Debug-Meldungen (Optionen, Templates, aufgerufene mPDF-Methoden, Ergebnis) in das MODX-Log. Der Standardwert ist die Systemeinstellung formit2pdf.debug.';
$_lang['formit2pdf.formit2pdf.pdfDefaultFont'] = 'Standard-Schriftart der generierten PDF-Datei';
$_lang['formit2pdf.formit2pdf.pdfDefaultFontSize'] = 'Standard-Schriftgröße der generierten PDF-Datei';
$_lang['formit2pdf.formit2pdf.pdfFilename'] = 'Dateiname der generierten PDF-Datei';
$_lang['formit2pdf.formit2pdf.pdfFormat'] = 'PDF-Seitengröße. Wenn Sie die Ausrichtung einer "benannten" PDF-Seitengröße ändern möchten, müssen Sie -L an die PDF-Seitengrößenangabe anhängen (z. B. A4-L).';
$_lang['formit2pdf.formit2pdf.pdfMgb'] = 'Unterer Rand der generierten PDF-Datei';
$_lang['formit2pdf.formit2pdf.pdfMgf'] = 'Fußzeilenrand der generierten PDF-Datei';
$_lang['formit2pdf.formit2pdf.pdfMgh'] = 'Kopfzeilenrand der generierten PDF-Datei';
$_lang['formit2pdf.formit2pdf.pdfMgl'] = 'Linker Rand der generierten PDF-Datei';
$_lang['formit2pdf.formit2pdf.pdfMgr'] = 'Rechter Rand der generierten PDF-Datei';
$_lang['formit2pdf.formit2pdf.pdfMgt'] = 'Oberer Rand der generierten PDF-Datei';
$_lang['formit2pdf.formit2pdf.pdfMode'] = 'mPDF Modus. Mögliche Werte finden Sie auf den Seiten <a href="https://mpdf.github.io/reference/mpdf-functions/mpdf.html#parameters" target="_blank">Modus Parameter</a> und <a href="https://mpdf.github.io/fonts-languages/choosing-a-configuration-v5-x.html" target="_blank">Auswahl einer Konfiguration</a> in der mPDF-Dokumentation.';
$_lang['formit2pdf.formit2pdf.pdfMPDFMethods'] = 'JSON-kodiertes Array von aufrufbaren mPDF-Methodennamen';
$_lang['formit2pdf.formit2pdf.pdfMultiSeparator'] = 'Das Trennzeichen für Array-Werte, die über Checkboxen/Multiselects gesendet werden. Der Standardwert ist ‘, ’ (Komma und Leerzeichen).';
$_lang['formit2pdf.formit2pdf.pdfOrientation'] = 'PDF-Seitenausrichtung: P (Hochformat) oder L (Querformat). Ein Suffix -P oder -L der Seitengröße (z. B. A4-L) überschreibt diesen Wert.';
$_lang['formit2pdf.formit2pdf.pdfOwnerPassword'] = 'Kennwort für den vollen Zugriff und für die Berechtigungen der generierten PDF-Datei';
$_lang['formit2pdf.formit2pdf.pdfPermissions'] = 'JSON-kodiertes Array von Berechtigungen, die dem Endbenutzer der PDF-Datei gewährt werden. Mögliche Werte finden Sie unter <a href="https://mpdf.github.io/reference/mpdf-functions/setprotection.html#parameters">Berechtigungen</a> in der mPDF-Dokumentation.';
$_lang['formit2pdf.formit2pdf.pdfStationery'] = 'Geben Sie eine externe PDF-Datei an, die als Briefpapier in der generierten PDF-Datei verwendet werden soll. Die letzte Seite der externen PDF-Datei wird wiederholt, wenn die generierte PDF-Datei mehr Seiten als die externe PDF-Datei enthält. Die Platzhalter {core_path}, {base_path} und {assets_path} können in dieser Einstellung verwendet werden.';
$_lang['formit2pdf.formit2pdf.pdfStyleTpl'] = 'Template Chunk für den PDF-Stil';
$_lang['formit2pdf.formit2pdf.pdfTextTpl'] = 'Template Chunk für den PDF-Text';
$_lang['formit2pdf.formit2pdf.pdfTitle'] = 'Titel der PDF-Datei';
$_lang['formit2pdf.formit2pdf.pdfUserPassword'] = 'Benötigtes Passwort zum Öffnen der generierten PDF-Datei';
