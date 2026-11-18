<?php

declare(strict_types=1);

namespace Uiskz\Transfer;

/**
 * Transfer options found by search.
 * @author Ignat Suprun <i.suprun@uis.kz>
 * @package Uiskz\Transfer
 * @version 1.0.0
 */
final readonly class TransferSearchResponse
{
    /**
     * @var list<TransferOption> Found options in the order the provider returned them
     */
    public array $options;

    /**
     * @param TransferOption ...$options Found options
     */
    public function __construct(TransferOption ...$options)
    {
        $this->options = array_values($options);
    }

    /**
     * Finds an option by its id.
     *
     * @param string $id Option id ({@see TransferOption::$id})
     * @return TransferOption|null Null if there is no such option
     */
    public function getOption(string $id): ?TransferOption
    {
        foreach ($this->options as $option) {
            if ($option->id === $id) {
                return $option;
            }
        }

        return null;
    }

    /**
     * Whether nothing was found.
     *
     * @return bool
     */
    public function isEmpty(): bool
    {
        return $this->options === [];
    }
}
