<?php

namespace FriendsOfTwig\Twigcs\Tests\Unit\Reporter;

use FriendsOfTwig\Twigcs\Reporter\CsvReporter;
use FriendsOfTwig\Twigcs\Reporter\GithubActionReporter;
use FriendsOfTwig\Twigcs\Reporter\ReporterInterface;
use FriendsOfTwig\Twigcs\Validator\Violation;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console;

/**
 * @internal
 */
#[CoversClass(CsvReporter::class)]
final class GithubActionReporterTest extends TestCase
{
    public function testReport(): void
    {
        $output = $this->createMock(Console\Output\OutputInterface::class);

        $output
            ->expects(self::once())
            ->method('writeln')
            ->with('::error file=template.twig,line=10,col=20::You are not allowed to do that.')
        ;

        $reporter = new GithubActionReporter(self::createStub(ReporterInterface::class));

        $reporter->report(
            $output,
            [
                new Violation('template.twig', 10, 20, 'You are not allowed to do that.'),
            ]
        );
    }
}
