# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.7] - TBA

### Security

- Escape the submitted form values in the default tplFormIt2PDFText chunk, so that submitted HTML is not rendered in the PDF. Custom text chunks need the `:escape` output filter for their placeholders, too

### Added

- Add debug messages to the MODX log, if the pdfDebug property or the debug system setting is enabled
- Add the multiSeparator system setting, that is the default of the pdfMultiSeparator property

### Changed

- Only pass the default snippet properties and the set snippet parameters to the hooks

### Fixed

- Don't log the suppressed open_basedir warnings of Composer during the installation
- Fix the pdfCreator property and the author and creator system settings being ignored
- Fix custom fonts not being loaded from the custom fonts folder
- Fix arguments of mPDF methods not being read from snippet properties
- Fix the descriptions of the debug setting, the orientation and the multiSeparator default
- Fix the download and GitHub links in the installation documentation
- Improve the handling of submitted values and uploaded files
- Fix @FILE bound templates being looked up in the wrong folder
- Restrict the debug output to logged in manager users

## [1.0.6] - 2026-05-20

### Security

- Update Setasign FPDI dependency to fix a security issue

## [1.0.5] - 2025-09-28

### Fixed

- Fix not translated paths containing {base_path}, {core_path} or {assets_path} in the hook properties

## [1.0.4] - 2025-08-08

### Fixed

- Update Setasign FPDI dependency to fix a security issue

## [1.0.3] - 2024-11-13

### Added

- New pdfStationery property for the FormIt2PDF hook

## [1.0.2] - 2023-03-12

### Fixed

- Fix array values are not parsed in PDF

## [1.0.1] - 2022-09-20

### Added

- New pdfMultiSeparator property for the FormIt2PDF hook
- Combine array values with the string in pdfMultiSeparator property

## [1.0.0] - 2022-09-15

### Added

- Initial release for MODX Revolution
