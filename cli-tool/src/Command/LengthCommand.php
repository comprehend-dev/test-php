<?php

namespace Convert\Command;

use Convert\Length;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'length', description: 'Convert a length, as in "convert length 5 km mi"')]
final class LengthCommand extends Command
{
    protected function configure(): void
    {
        $this
            ->addArgument('value', InputArgument::REQUIRED)
            ->addArgument('from', InputArgument::REQUIRED, 'One of: '.implode(', ', Length::units()))
            ->addArgument('to', InputArgument::REQUIRED);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $length = new Length();
        $from = $input->getArgument('from');
        $to = $input->getArgument('to');
        if (!$length->knows($from) || !$length->knows($to)) {
            $output->writeln('<error>Units are '.implode(', ', Length::units()).'</error>');

            return Command::INVALID;
        }

        $output->writeln(sprintf('%.3f %s', $length->convert((float) $input->getArgument('value'), $from, $to), $to));

        return Command::SUCCESS;
    }
}
