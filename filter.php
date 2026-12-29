<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Given XML multilinguage text, return relevant text according to
 * current language:
 *   - look for multilang blocks in the text.
 *   - if there exists texts in the currently active language, print them.
 *   - else, if there exists texts in the current parent language, print them.
 *   - else, print the first language in the text.
 * Please note that English texts are not used as default anymore!
 *
 * This version is based on original multilang filter by Gaetan Frenoy,
 * rewritten by valery fremaux.
 *
 * Following new syntax is not compatible with old one:
 *   <span lang="XX" class="multilang">one lang</span>
 *
 * @package     filter_multilangenhanced
 * @author      Valery Fremaux <valery.fremaux@gmail.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @copyright  2018 Andrew Nicols <andrew@nicols.co.uk>
 */

defined('MOODLE_INTERNAL') || die;

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

debugging('This file is no longer required in Moodle 4.5+. Please do not include/require it.', DEBUG_DEVELOPER);
