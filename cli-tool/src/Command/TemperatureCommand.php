<?php

namespace Convert\Command;

use Convert\Temperature;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'temperature', description: 'Convert a temperature between C, F and K')]
final class TemperatureCommand extends Command
{
    protected function configure(): void
    {
        $this
            ->addArgument('value', InputArgument::REQUIRED, 'The temperature to convert')
            ->addOption('from', 'f', InputOption::VALUE_REQUIRED, 'Unit to convert from', 'C')
            ->addOption('to', 't', InputOption::VALUE_REQUIRED, 'Unit to convert to', 'F');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $from = Temperature::from(strtoupper($input->getOption('from')));
            $to = Temperature::from(strtoupper($input->getOption('to')));
        } catch (\ValueError) {
            $output->writeln('<error>Units are C, F or K</error>');

            return Command::INVALID;
        }

        $result = $from->convert((float) $input->getArgument('value'), $to);
        $output->writeln(sprintf('%.2f %s', $result, $to->value));

        return Command::SUCCESS;
    }
}
