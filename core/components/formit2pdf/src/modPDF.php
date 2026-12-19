<?php
/**
 * modPDF
 *
 * @package formit2pdf
 * @subpackage classfile
 */

namespace TreehillStudio\FormIt2PDF;

use modX;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Mpdf\Mpdf;
use Mpdf\MpdfException;
use xPDO;

/**
 * Class modPDF
 *
 * Extended mPDF class and use the MODX log for error messages
 */
class modPDF extends Mpdf
{
    /**
     * A reference to the modX instance
     * @var modX $modx
     */
    public $modx;

    /**
     * The namespace
     * @var string $namespace
     */
    public $namespace = 'modpdf';

    /**
     * The version
     * @var string $version
     */
    public $version = '1.1.0';

    /**
     * The class options
     * @var array $options
     */
    public $options = [];

    /**
     * modPDF constructor
     *
     * @param modX $modx A reference to the modX instance.
     * @param array $options An array of options. Optional.
     * @throws MpdfException
     */
    function __construct(modX &$modx, array $options = [])
    {
        $this->modx =& $modx;

        $corePath = $this->getOption('core_path', $options, $this->modx->getOption('core_path') . 'components/' . $this->namespace . '/');
        $assetsPath = $this->getOption('assets_path', $options, $this->modx->getOption('assets_path') . 'components/' . $this->namespace . '/');
        $assetsUrl = $this->getOption('assets_url', $options, $this->modx->getOption('assets_url') . 'components/' . $this->namespace . '/');
        $pdfPath = $this->getOption('pdf_path', $options, $this->modx->getOption('assets_path') . 'pdf/');
        $pdfUrl = $this->getOption('pdf_url', $options, $this->modx->getOption('assets_url') . 'pdf/');

        // Load some default paths for easier management
        $this->options = array_merge([
            'namespace' => $this->namespace,
            'version' => $this->version,
            'assetsPath' => $assetsPath,
            'assetsUrl' => $assetsUrl,
            'cssUrl' => $assetsUrl . 'css/',
            'jsUrl' => $assetsUrl . 'js/',
            'imagesUrl' => $assetsUrl . 'images/',
            'corePath' => $corePath,
            'modelPath' => $corePath . 'model/',
            'vendorPath' => $corePath . 'vendor/',
            'chunksPath' => $corePath . 'elements/chunks/',
            'pagesPath' => $corePath . 'elements/pages/',
            'snippetsPath' => $corePath . 'elements/snippets/',
            'pluginsPath' => $corePath . 'elements/plugins/',
            'controllersPath' => $corePath . 'controllers/',
            'processorsPath' => $corePath . 'processors/',
            'templatesPath' => $corePath . 'templates/',
            'connectorUrl' => $assetsUrl . 'connector.php',
            'pdfPath' => $pdfPath,
            'pdfUrl' => $pdfUrl
        ], $options);

        $config = [
            'mode' => $this->getOption('mode', $options, ''),
            'format' => $this->getOption('format', $options, 'A4'),
            'default_font_size' => (int)$this->getOption('defaultFontSize', $options, ''),
            'default_font' => $this->getOption('defaultFont', $options, ''),
            'margin_left' => (int)$this->getOption('mgl', $options, 15),
            'margin_right' => (int)$this->getOption('mgr', $options, 15),
            'margin_top' => (int)$this->getOption('mgt', $options, 16),
            'margin_bottom' => (int)$this->getOption('mgb', $options, 16),
            'margin_header' => (int)$this->getOption('mgh', $options, 9),
            'margin_footer' => (int)$this->getOption('mgf', $options, 9),
            'orientation' => $this->getOption('orientation', $options, 'P')
        ];

        $customFonts = $this->getOption('customFonts', $options, '[]');
        if (is_string($customFonts) && $customFonts !== '') {
            $customFonts = json_decode($customFonts, true);
            if (!is_array($customFonts)) {
                $this->modx->log(xPDO::LOG_LEVEL_ERROR, 'customFonts does not contain a JSON encoded array.', '', 'modPDF');
            }
        }

        $customFontsFolder = (string)$this->getOption('customFontsFolder', $options, '');
        $debug = (bool)$this->getOption('debug', $options, false);

        // The custom fonts have to be known by mPDF during construction
        if (is_array($customFonts) && $customFonts && $customFontsFolder !== '' && is_dir($customFontsFolder)) {
            $configDefaults = (new ConfigVariables())->getDefaults();
            $fontDefaults = (new FontVariables())->getDefaults();
            $config['fontDir'] = array_merge($configDefaults['fontDir'], [$customFontsFolder]);
            $config['fontdata'] = $customFonts + $fontDefaults['fontdata'];
            if ($debug) {
                $this->modx->log(xPDO::LOG_LEVEL_INFO, 'Custom fonts loaded from ' . $customFontsFolder . ': ' . implode(', ', array_keys($customFonts)), '', 'FormIt2PDF');
            }
        } elseif ($debug && is_array($customFonts) && $customFonts) {
            $this->modx->log(xPDO::LOG_LEVEL_WARN, 'Custom fonts are not used, the custom fonts folder is not set or not a directory: "' . $customFontsFolder . '"', '', 'FormIt2PDF');
        }

        parent::__construct($config);
    }

    /**
     * Get a local configuration option or a namespaced system setting by key.
     *
     * @param string $key The option key to search for.
     * @param array $options An array of options that override local options.
     * @param mixed $default The default value returned if the option is not found locally or as a
     * namespaced system setting; by default this value is null.
     * @return mixed The option value or the default value specified.
     */
    public function getOption($key, $options = [], $default = null)
    {
        $option = $default;
        if (!empty($key) && is_string($key)) {
            if ($options != null && array_key_exists($key, $options)) {
                $option = $options[$key];
            } elseif (array_key_exists($key, $this->options)) {
                $option = $this->options[$key];
            } elseif (array_key_exists("$this->namespace.$key", $this->modx->config)) {
                $option = $this->modx->getOption("$this->namespace.$key");
            }
        }
        return $option;
    }
}
