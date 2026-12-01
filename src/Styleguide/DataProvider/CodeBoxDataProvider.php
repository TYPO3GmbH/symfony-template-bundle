<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class CodeBoxDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'codebox';
    }

    public function getData(): array
    {
        $fetch = 'git fetch https://review.typo3.org/Packages/TYPO3.CMS refs/changes/42/91042/3';

        return [
            'commands' => [
                ['label' => 'Check out patch set 3', 'command' => $fetch . ' && git checkout FETCH_HEAD'],
                ['label' => 'Cherry-pick onto main', 'command' => $fetch . ' && git cherry-pick FETCH_HEAD'],
            ],
            'message' => [
                'text' => "[BUGFIX] Avoid a reload when one field of several rows is edited\n\nThe list view asked for a reload after a field of several records\nwas edited, although no other field of them is shown.\n\nOnly the field that changed is checked now.",
                'footer' => [
                    ['label' => 'Resolves', 'issue' => 91089],
                    ['label' => 'Related', 'issue' => 90412],
                    ['label' => 'Releases', 'text' => 'main, 13.4'],
                ],
            ],
            'php' => "<?php\n\n// Counts the open issues of a category\nfinal class IssueCounter\n{\n    public function count(string \$category, bool \$open = true): int\n    {\n        return \\count(\$this->issues->findBy(['category' => \$category, 'open' => \$open]));\n    }\n}",
            'twig' => "{% for issue in issues|slice(0, 20) %}\n    <a class=\"row-list-item\" href=\"{{ path('issue_show', {id: issue.id}) }}\">#{{ issue.id }}</a>\n{% endfor %}",
            'output' => "composer require t3g/symfony-template-bundle\n./composer.json has been updated\nRunning composer update t3g/symfony-template-bundle\nLoading composer repositories with package information\nUpdating dependencies\nLock file operations: 1 install, 0 updates, 0 removals\n  - Locking t3g/symfony-template-bundle (7.2.0)",
        ];
    }
}
