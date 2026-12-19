<?php
/**
 * FormIt2PDFHook Hook
 *
 * @package formit2pdf
 * @subpackage snippet
 */

namespace TreehillStudio\FormIt2PDF\Snippets;

use modPHPMailer;
use xPDO;

class FormIt2PDFHook extends Hook
{
    /**
     * Get default snippet properties.
     *
     * @return array
     */
    public function getDefaultProperties()
    {
        return [
            'debug::bool' => $this->formit2pdf->getOption('debug', [], false),
            'filename' => 'attachment.pdf',
            'mode' => $this->formit2pdf->getOption('mode'),
            'format' => $this->formit2pdf->getOption('format'),
            'defaultFontSize' => $this->formit2pdf->getOption('defaultFontSize'),
            'defaultFont' => $this->formit2pdf->getOption('defaultFont'),
            'mgl' => $this->formit2pdf->getOption('mgl'),
            'mgr' => $this->formit2pdf->getOption('mgr'),
            'mgt' => $this->formit2pdf->getOption('mgt'),
            'mgb' => $this->formit2pdf->getOption('mgb'),
            'mgh' => $this->formit2pdf->getOption('mgh'),
            'mgf' => $this->formit2pdf->getOption('mgf'),
            'orientation' => $this->formit2pdf->getOption('orientation'),
            'customFonts' => $this->formit2pdf->getOption('customFonts'),
            'customFontsFolder' => $this->formit2pdf->getOption('customFontsFolder'),
            'textTpl' => $this->formit2pdf->getOption('textTpl'),
            'styleTpl' => $this->formit2pdf->getOption('styleTpl'),
            'title' => $this->modx->getOption('site_name'),
            'author' => $this->formit2pdf->getOption('author') ?: $this->modx->getOption('site_name'),
            'creator' => $this->formit2pdf->getOption('creator') ?: $this->modx->getOption('site_url') . ' powered by ' . $this->modx->lexicon('formit2pdf') . '/mPDF',
            'userPassword' => $this->formit2pdf->getOption('userPassword'),
            'ownerPassword' => $this->formit2pdf->getOption('ownerPassword'),
            'permissions' => $this->formit2pdf->getOption('permissions'),
            'mPDFMethods' => $this->formit2pdf->getOption('mPDFMethods'),
            'multiSeparator' => $this->formit2pdf->getOption('multiSeparator'),
            'stationery' => $this->formit2pdf->getOption('stationery'),
        ];
    }

    /**
     * Execute the hook and return success.
     *
     * @return bool
     * @throws /Exception
     */
    public function execute()
    {
        $this->formit2pdf->debugEnabled = (bool)$this->getProperty('debug');

        $pdfOptions = [
            'debug' => $this->getProperty('debug'),
            'mode' => $this->getProperty('mode'),
            'format' => $this->getProperty('format'),
            'defaultFontSize' => $this->getProperty('defaultFontSize'),
            'defaultFont' => $this->getProperty('defaultFont'),
            'mgl' => $this->getProperty('mgl'),
            'mgr' => $this->getProperty('mgr'),
            'mgt' => $this->getProperty('mgt'),
            'mgb' => $this->getProperty('mgb'),
            'mgh' => $this->getProperty('mgh'),
            'mgf' => $this->getProperty('mgf'),
            'orientation' => $this->getProperty('orientation'),
            'customFonts' => $this->getProperty('customFonts'),
            'customFontsFolder' => $this->formit2pdf->translatePath($this->getProperty('customFontsFolder')),
            'pdfTpl' => $this->getProperty('textTpl'),
            'styleTpl' => $this->getProperty('styleTpl'),
            'title' => $this->getProperty('title'),
            'author' => $this->getProperty('author'),
            'creator' => $this->getProperty('creator'),
            'userPassword' => $this->getProperty('userPassword'),
            'ownerPassword' => $this->getProperty('ownerPassword'),
            'permissions' => $this->getProperty('permissions'),
            'stationery' => $this->formit2pdf->translatePath($this->getProperty('stationery')),
            'mPDFMethods' => $this->getProperty('mPDFMethods'),
        ];

        // Add the arguments of the additional mPDF methods, i.e. pdfSetHTMLFooter
        $mpdfMethods = json_decode((string)$this->getProperty('mPDFMethods'), true);
        foreach (is_array($mpdfMethods) ? $mpdfMethods : [] as $method) {
            $value = $this->getProperty('pdf' . $method);
            if ($value !== null) {
                $pdfOptions[$method] = $value;
            }
        }

        $this->formit2pdf->debug('Options: ' . $this->formit2pdf->debugOptions($pdfOptions));

        $values = [];
        $formfields = [];
        foreach ($this->hook->getValues() as $key => $value) {
            if (is_array($value)) {
                $value = $this->joinValues($value);
            }
            $key = $this->encodeTags($key);
            $value = $this->encodeTags($value);
            $values[$key] = $value;
            $formfields[] = $key . ': ' . $value . "\n";
        }
        $formfields = implode("\n", $formfields);
        $this->formit2pdf->debug('Form fields: ' . implode(', ', array_keys($values)) . ' (' . strlen($formfields) . ' bytes in formit2pdf.formfields)');
        $values['formit2pdf.formfields'] = $formfields;
        $this->hook->setValue('formit2pdf.formfields', $formfields);

        $result = $this->formit2pdf->createPDF($values, $pdfOptions);

        if ($result) {
            $this->formit2pdf->debug('Attaching ' . $this->getProperty('filename') . ' (' . strlen($result) . ' bytes) to the mail');
            /** @var modPHPMailer $mail */
            $mail = $this->hook->modx->getService('mail', 'mail.modPHPMailer');
            $mail->mailer->AddStringAttachment($result, $this->getProperty('filename'));
        } else {
            $this->formit2pdf->debug('The PDF could not be created.', xPDO::LOG_LEVEL_ERROR);
            $this->hook->addError('formit2pdf', $this->modx->lexicon('formit2pdf.error_create_pdf'));
            return false;
        }

        return true;
    }

    /**
     * Join an array value to a string. Uploaded files are reduced to their names.
     *
     * @param array $value
     * @return string
     */
    protected function joinValues(array $value)
    {
        if (isset($value['tmp_name'])) {
            $value = array_map(function ($name) {
                return htmlspecialchars((string)$name, ENT_QUOTES, 'UTF-8');
            }, array_filter((array)($value['name'] ?? [])));
        }
        $result = [];
        foreach ($value as $item) {
            $item = is_array($item) ? $this->joinValues($item) : (string)$item;
            if ($item !== '') {
                $result[] = $item;
            }
        }
        return implode($this->getProperty('multiSeparator'), $result);
    }

    /**
     * Encode square brackets, so that submitted values are not parsed as MODX tags.
     *
     * @param mixed $value
     * @return mixed
     */
    protected function encodeTags($value)
    {
        return is_string($value) ? str_replace(['[', ']'], ['&#91;', '&#93;'], $value) : $value;
    }
}
