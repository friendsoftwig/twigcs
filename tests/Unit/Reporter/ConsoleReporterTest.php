<?php

namespace FriendsOfTwig\Twigcs\Tests\Unit\Reporter;

use FriendsOfTwig\Twigcs\Reporter\ConsoleReporter;
use FriendsOfTwig\Twigcs\Validator\Violation;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console;

/**
 * @internal
 */
#[CoversClass(ConsoleReporter::class)]
final class ConsoleReporterTest extends TestCase
{
    public function testReport(): void
    {
        $output = new Console\Output\BufferedOutput();

        $reporter = new ConsoleReporter();

        $reporter->report(
            $output,
            [
                new Violation('template.twig', 10, 20, 'You are not allowed to do that.'),
            ]
        );

        $expected = <<<'TXT'
            template.twig
            l.10 c.20 : ERROR You are not allowed to do that.
            1 violation(s) found

            TXT;

        self::assertSame($expected, $output->fetch());
    }
}
