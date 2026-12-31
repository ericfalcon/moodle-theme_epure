<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace theme_epure;

/**
 * Tests of the capability theme/epure:configure: the settings of Épure without the rest of the administration.
 *
 * @package    theme_epure
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class configure_capability_test extends \advanced_testcase {
    /**
     * The pages of the administration that a user can open, among some of Épure and some of Moodle. The role has
     * moodle/my:configsyspages in both cases: Moodle reads the settings of the themes only for the users who have it,
     * moodle/tag:manage or moodle/site:config (admin/settings/appearance.php).
     *
     * @param bool $configure Whether the user is given theme/epure:configure.
     * @return array Name of the page => whether it is open.
     */
    private function pages(bool $configure): array {
        global $CFG;
        require_once($CFG->libdir . '/adminlib.php');
        $user = $this->getDataGenerator()->create_user();
        $system = \context_system::instance();
        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('moodle/my:configsyspages', CAP_ALLOW, $roleid, $system->id, true);
        if ($configure) {
            assign_capability('theme/epure:configure', CAP_ALLOW, $roleid, $system->id, true);
        }
        role_assign($roleid, $user->id, $system->id);
        $this->setUser($user);
        $root = admin_get_root(true, true);
        $open = [];
        foreach (
            ['themesettingepure', 'theme_epure_vocabulary',
                'theme_epure_setup', 'theme_epure_a11ystatement', 'systempaths', 'additionalhtml', 'editusers'] as $name
        ) {
            $page = $root->locate($name);
            $open[$name] = $page !== null && $page->check_access();
        }
        return $open;
    }

    /**
     * Given the capability, a user opens the settings of Épure, and nothing else of the administration.
     */
    public function test_configure(): void {
        $this->resetAfterTest();
        $open = $this->pages(true);
        foreach (
            ['themesettingepure', 'theme_epure_vocabulary',
                'theme_epure_setup', 'theme_epure_a11ystatement'] as $name
        ) {
            $this->assertTrue($open[$name], $name);
        }
        foreach (['systempaths', 'additionalhtml', 'editusers'] as $name) {
            $this->assertFalse($open[$name], $name);
        }
    }

    /**
     * Without it, the settings of Épure stay closed, as the rest of the administration.
     */
    public function test_without(): void {
        $this->resetAfterTest();
        $this->assertSame([], array_keys(array_filter($this->pages(false))));
    }
}
