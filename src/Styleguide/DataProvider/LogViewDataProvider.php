<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class LogViewDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'logview';
    }

    public function getData(): array
    {
        return [
            'entries' => [
                ['at' => '10:40:09', 'level' => 'info', 'message' => '214 issues were changed since 10:35.', 'step' => 'Import the issues changed since the last run'],
                ['at' => '10:40:12', 'level' => 'warning', 'message' => 'Forge answered 500 Internal Server Error for /issues/105432.json.', 'ref' => '#105432', 'step' => 'Import the issues changed since the last run'],
                ['at' => '10:40:31', 'level' => 'notice', 'message' => 'Forge allows 1,200 requests in 10 minutes: waited 40 s.', 'step' => 'Load the users from Forge'],
                [
                    'at' => '10:40:49', 'level' => 'error', 'message' => 'The bulk request failed: 400 Bad Request.', 'step' => 'Lift the stored documents',
                    'exception' => [
                        'class' => 'Elastic\Elasticsearch\Exception\ClientResponseException',
                        'location' => 'vendor/elasticsearch/elasticsearch/src/Response/Elasticsearch.php:65',
                        'trace' => "Elastic\\Elasticsearch\\Exception\\ClientResponseException: 400 Bad Request\n  at vendor/elasticsearch/elasticsearch/src/Response/Elasticsearch.php:65\n  #0 src/Search/Indexer.php(112): Elasticsearch->bulk()\n  #1 src/Command/BackfillCommand.php(88): Indexer->flush()",
                    ],
                ],
            ],
            'notLogged' => 12,
        ];
    }
}
