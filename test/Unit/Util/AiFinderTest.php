<?php

declare(strict_types=1);

namespace Janisvepris\Gs1Decoder\Test\Unit\Util;

use Janisvepris\Gs1Decoder\ApplicationIdentifier\Contract\ApplicationIdentifierInterface;
use Janisvepris\Gs1Decoder\ApplicationIdentifier\Gtin;
use Janisvepris\Gs1Decoder\Util\AiFinder;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class AiFinderTest extends TestCase
{
    public function testOnlyClassesInTheApplicationIdentifierDirectoryAreDiscovered(): void
    {
        // a concrete identifier declared outside src/ApplicationIdentifier must not be discovered:
        // AiFinder feeds docs/SupportedIdentifiers.md and the default map assertions
        $foreign = new class extends Gtin {};

        $aiClasses = AiFinder::all();

        static::assertContains(Gtin::class, $aiClasses);
        static::assertNotContains($foreign::class, $aiClasses);

        $directory = realpath(__DIR__.'/../../../src/ApplicationIdentifier');

        static::assertNotFalse($directory);

        foreach ($aiClasses as $aiClass) {
            $fileName = (new ReflectionClass($aiClass))->getFileName();

            static::assertNotFalse($fileName, sprintf('Class "%s" has no source file', $aiClass));
            static::assertSame(
                $directory,
                \dirname($fileName),
                sprintf('Class "%s" is not declared in the application identifier directory', $aiClass),
            );
        }
    }

    public function testClassDiscovery(): void
    {
        $aiClasses = AiFinder::all();

        static::assertGreaterThan(0, count($aiClasses));
        static::assertContains(Gtin::class, $aiClasses);

        foreach ($aiClasses as $aiClass) {
            static::assertTrue(
                class_exists($aiClass),
                sprintf('Class "%s" does not exist', $aiClass),
            );

            static::assertTrue(
                is_subclass_of($aiClass, ApplicationIdentifierInterface::class),
                sprintf('Class "%s" is not a subclass of "%s"', $aiClass, ApplicationIdentifierInterface::class),
            );

            $reflection = new ReflectionClass($aiClass);

            static::assertTrue(
                $reflection->isInstantiable(),
                sprintf('Class "%s" is not instantiable', $aiClass),
            );
            static::assertFalse(
                $reflection->isAbstract(),
                sprintf('Class "%s" is abstract', $aiClass),
            );
            static::assertFalse(
                $reflection->isInterface(),
                sprintf('Class "%s" is an interface', $aiClass),
            );
        }
    }
}
