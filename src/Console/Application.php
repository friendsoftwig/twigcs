<?php

namespace FriendsOfTwig\Twigcs\Console;

use FriendsOfTwig\Twigcs\Container;
use Symfony\Component\Console\Application as BaseApplication;
use Symfony\Component\Console\Command\Command;

class Application extends BaseApplication
{
    public const NAME = 'twigcs';
    public const VERSION = '@__VERSION__@';

    private Container $container;

    public function __construct(bool $singleCommand = true)
    {
        parent::__construct(self::NAME, self::VERSION);

        $this->container = new Container();
        $command = new LintCommand();
        $this->addCommand($command);
        $this->addCommand(new RegDebugCommand());

        $this->setDefaultCommand($command->getName(), $singleCommand);
    }

    /**
     * @param callable|Command $command
     */
    public function addCommand($command): ?Command
    {
        if ($command instanceof ContainerAwareCommand) {
            $command->setContainer($this->container);
        }

        // Symfony Console 7.4+ provides addCommand(), earlier versions only provide add()
        if (method_exists(BaseApplication::class, 'addCommand')) {
            return parent::addCommand($command);
        }

        // For Symfony Console < 7.4, ensure we only pass Command instances
        if (!$command instanceof Command) {
            throw new \InvalidArgumentException('Command must be an instance of '.Command::class.' for Symfony Console < 7.4');
        }

        return parent::add($command);
    }

    /**
     * Symfony Console < 8.0 registers its default commands through add() when a subclass overrides
     * addCommand() but not add(), which is deprecated since Symfony Console 7.4. Overriding add()
     * makes every registration go through addCommand().
     */
    public function add(Command $command): ?Command
    {
        return $this->addCommand($command);
    }
}
