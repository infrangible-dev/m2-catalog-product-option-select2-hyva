<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionSelect2Hyva\Test\Unit\Plugin\Hyva\Theme\ViewModel;

use Hyva\Theme\ViewModel\CustomOption as Subject;
use Infrangible\CatalogProductOptionSelect2Hyva\Plugin\Hyva\Theme\ViewModel\CustomOption;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * Tests the type of the option while Hyvä renders it.
 */
class CustomOptionTest extends TestCase
{
    /**
     * Returns the type of the option and the types that are set.
     *
     * @return array
     * @phpstan-return array<string, array{string, string[]}>
     */
    public static function getTypes(): array
    {
        return [
            'select2' => ['select2', ['drop_down', 'select2']],
            'radio'   => ['radio', []]
        ];
    }

    /**
     * Options of the type "Select2" are rendered as drop-down and keep their type, other options stay unchanged.
     *
     * @param string $type
     * @param string[] $expectedTypes
     *
     * @return void
     *
     * @dataProvider getTypes
     */
    #[DataProvider('getTypes')]
    public function testRendersAsDropDown(string $type, array $expectedTypes): void
    {
        $setTypes = [];

        $this->assertSame(
            'HTML',
            (new CustomOption())->aroundGetOptionHtml(
                $this->createStub(Subject::class),
                static fn(): string => 'HTML',
                $this->createOption($type, $setTypes),
                $this->createStub(Product::class)
            )
        );
        $this->assertSame($expectedTypes, $setTypes);
    }

    /**
     * The type is restored if rendering fails.
     *
     * @return void
     */
    public function testRestoresTypeAfterException(): void
    {
        $setTypes = [];

        try {
            (new CustomOption())->aroundGetOptionHtml(
                $this->createStub(Subject::class),
                fn(): string => $this->failRendering(),
                $this->createOption('select2', $setTypes),
                $this->createStub(Product::class)
            );
            $this->fail('The exception was not passed on');
        } catch (RuntimeException $exception) {
            $this->assertSame('failed', $exception->getMessage());
        }

        $this->assertSame(['drop_down', 'select2'], $setTypes);
    }

    /**
     * Creates an option that collects the types it gets.
     *
     * @param string $type
     * @param string[] $setTypes
     *
     * @return Option
     */
    private function createOption(string $type, array &$setTypes): Option
    {
        $option = $this->createStub(Option::class);
        $option->method('getType')->willReturn($type);
        $option->method('setType')->willReturnCallback(
            static function (string $newType) use (&$setTypes, $option): Option {
                $setTypes[] = $newType;

                return $option;
            }
        );

        return $option;
    }

    /**
     * Throws the exception of a template that fails.
     *
     * @return never
     */
    private function failRendering(): never
    {
        throw new RuntimeException('failed');
    }
}
