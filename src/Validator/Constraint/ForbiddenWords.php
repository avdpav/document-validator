<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Validator\Constraint;

use Avpav\DocumentValidator\Validator\Result;
use Avpav\DocumentValidator\Validator\UnsupportedValueException;
use Avpav\DocumentValidator\Validator\ValidatorInterface;
use Override;

class ForbiddenWords implements ConstraintInterface, ValidatorInterface
{
    private const DEFAULT_MESSAGE = 'The word \'%s\' is not allowed';

    public function __construct(
        private array $forbiddenWords,
        private bool $caseSensitive = false,
        public string $message = self::DEFAULT_MESSAGE,
    ) {
        if (!$this->caseSensitive) {
            $this->forbiddenWords = \array_map(fn(string $w) => \strtolower($w), $this->forbiddenWords);
        }
    }

    #[Override]
    public function getValidator(): ValidatorInterface
    {
        return $this;
    }

    #[Override]
    public function validate(mixed $value): Result
    {
        if (!$this->supports($value)) {
            throw new UnsupportedValueException($value, 'string');
        }

        $words = $this->getWords($value);
        $result = new Result();

        foreach ($this->forbiddenWords as $forbiddenWord) {
            $forbiddenWord = $this->caseSensitive ? $forbiddenWord : \strtolower($forbiddenWord);
            if (\in_array($forbiddenWord, $words)) {
                $result->addError(new ConstraintViolation(\sprintf($this->message, $forbiddenWord)));
            }
        }

        return $result;
    }

    #[Override]
    public function supports(mixed $value): bool
    {
        return \is_string($value);
    }

    private function getWords(string $text): array
    {
        $words = \str_word_count($text, 1);
        if (!$this->caseSensitive) {
            $words = \array_map(fn(string $w) => \strtolower($w), $words);
        }

        return $words;
    }
}
