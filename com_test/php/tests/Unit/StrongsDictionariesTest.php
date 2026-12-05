<?php

namespace BibleSuperSearch\Common\Tests\Unit;

use BibleSuperSearch\Common\Tests\Support\Fixtures;
use BibleSuperSearch\Common\Tests\Support\TestOptions;
use PHPUnit\Framework\TestCase;

/**
 * The 'strongsDictionaryDefault' selector list built by getStrongsDictionariesDefault().
 */
class StrongsDictionariesTest extends TestCase
{
    protected function makeOptions($with_statics = true)
    {
        return new TestOptions([
            'options' => [],
            'statics' => $with_statics ? Fixtures::statics() : null,
        ]);
    }

    public function testNoStaticsMeansAnEmptyList()
    {
        $this->assertSame([], $this->makeOptions(false)->getStrongsDictionariesDefault());
    }

    public function testStaticsWithoutStrongsVolumesMeanAnEmptyList()
    {
        $statics = Fixtures::statics();
        unset($statics['volumes']);

        $this->assertSame([], $this->makeOptions()->getStrongsDictionariesDefault($statics));
    }

    /** The two pseudo-entries always come first, in this order, ahead of any dictionary. */
    public function testBibleAndLanguageDefaultsLeadTheList()
    {
        $list = $this->makeOptions()->getStrongsDictionariesDefault();

        $this->assertSame(['_bible', '_language'], array_slice(array_keys($list), 0, 2));
        $this->assertSame(['name' => 'Bible Default'], $list['_bible']);
        $this->assertSame(['name' => 'Language Default'], $list['_language']);
    }

    public function testEveryDictionaryIsListedOnce()
    {
        $keys = array_keys($this->makeOptions()->getStrongsDictionariesDefault());

        $expected = array_merge(['_bible', '_language'], array_keys(Fixtures::strongsDictionaries()));

        $this->assertCount(count($expected), $keys);
        $this->assertEqualsCanonicalizing($expected, $keys);
    }

    /** Dictionaries are ordered by language, then by name within a language. */
    public function testDictionariesAreOrderedByLanguageThenName()
    {
        $list = $this->makeOptions()->getStrongsDictionariesDefault();
        unset($list['_bible'], $list['_language']);

        $this->assertSame(
            ['bdbt', 'strongs', 'strong_fr', 'strong_de', 'strong_es'],
            array_keys($list)
        );
    }

    public function testDictionaryLabelsArePrefixedWithTheirLanguage()
    {
        $list = $this->makeOptions()->getStrongsDictionariesDefault();

        $this->assertSame('(English) Brown-Driver-Briggs / Thayer', $list['bdbt']['name']);
        $this->assertSame('(English) Strong\'s Exhaustive Concordance', $list['strongs']['name']);
        $this->assertSame('(French) Concordance Strong Francaise', $list['strong_fr']['name']);
        $this->assertSame('(German) Strong Woerterbuch', $list['strong_de']['name']);
        $this->assertSame('(Spanish) Diccionario Strong', $list['strong_es']['name']);
    }

    /** Only the label changes: the rest of the dictionary record passes through. */
    public function testOtherDictionaryFieldsAreUntouched()
    {
        $list = $this->makeOptions()->getStrongsDictionariesDefault();
        $original = Fixtures::strongsDictionaries()['strong_fr'];

        unset($list['strong_fr']['name'], $original['name']);

        $this->assertSame($original, $list['strong_fr']);
    }

    /** A dictionary without a language keeps its bare name and sorts ahead of the rest. */
    public function testDictionaryWithoutALanguageIsNotPrefixed()
    {
        $statics = Fixtures::statics();
        unset($statics['volumes']['strongs']['strong_de']['lang']);

        $list = $this->makeOptions()->getStrongsDictionariesDefault($statics);

        $this->assertSame('Strong Woerterbuch', $list['strong_de']['name']);
        $this->assertSame(['_bible', '_language', 'strong_de'], array_slice(array_keys($list), 0, 3));
    }

    /** Explicitly passed statics win over getStatics(). */
    public function testPassedStaticsAreUsedInsteadOfTheCachedOnes()
    {
        $statics = Fixtures::statics();
        $statics['volumes']['strongs'] = [
            'only' => Fixtures::strongsDictionary('only', 'Only Dictionary', 'Latin', 'la'),
        ];

        $list = $this->makeOptions()->getStrongsDictionariesDefault($statics);

        $this->assertSame(['_bible', '_language', 'only'], array_keys($list));
        $this->assertSame('(Latin) Only Dictionary', $list['only']['name']);
    }

    /**
     * What the settings page receives (wp/php/Options.php runs the list through
     * reformatItemsList): value/label rows, defaults first, labels prefixed.
     */
    public function testSelectorItemsForTheSettingsUi()
    {
        $options = $this->makeOptions();
        $items = $options->callReformatItemsList($options->getStrongsDictionariesDefault());

        $this->assertSame(['value' => '_bible', 'label' => 'Bible Default'], $items[0]);
        $this->assertSame(['value' => '_language', 'label' => 'Language Default'], $items[1]);
        $this->assertSame(['value' => 'bdbt', 'label' => '(English) Brown-Driver-Briggs / Thayer'], $items[2]);
        $this->assertSame(['value' => 'strongs', 'label' => '(English) Strong\'s Exhaustive Concordance'], $items[3]);
        $this->assertSame(['value' => 'strong_fr', 'label' => '(French) Concordance Strong Francaise'], $items[4]);
        $this->assertSame(['value' => 'strong_es', 'label' => '(Spanish) Diccionario Strong'], $items[6]);
        $this->assertCount(7, $items);
    }
}
