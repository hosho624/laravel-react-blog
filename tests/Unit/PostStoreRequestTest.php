<?php

namespace Tests\Unit;

use App\Http\Requests\PostStoreRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class PostStoreRequestTest extends TestCase
{
    use RefreshDatabase;

    /**
     * バリデーションルールのテスト
     *
     * @param array $data
     * @param bool $expected
     * @dataProvider validationDataProvider
     * @return void
     */
    public function test_validation_rules(array $data, bool $expected): void
    {
        $request = new PostStoreRequest();
        $rules = $request->rules();

        $validator = Validator::make($data, $rules);

        $this->assertEquals($expected, $validator->passes());
    }

    /**
     * バリデーションデータプロバイダー
     *
     * @return array
     */
    public static function validationDataProvider(): array
    {
        return [
            '有効なデータ' => [
                [
                    'title' => 'Test Title',
                    'body' => 'Test Body',
                    'status' => 1,
                    'tags' => 'tag1,tag2',
                    'images' => [],
                ],
                true
            ],
            'タイトルが空' => [
                [
                    'title' => '',
                    'body' => 'Test Body',
                    'status' => 1,
                    'tags' => [],
                    'image' => null,
                ],
                false
            ],
            '本文が空' => [
                [
                    'title' => 'Test Title',
                    'body' => '',
                    'status' => 1,
                    'tags' => [],
                    'image' => null,
                ],
                false
            ],
            'ステータスが不正' => [
                [
                    'title' => 'Test Title',
                    'body' => 'Test Body',
                    'status' => 99,
                    'tags' => [],
                    'image' => null,
                ],
                false
            ],
            '画像が不正な形式' => [
                [
                    'title' => 'Test Title',
                    'body' => 'Test Body',
                    'status' => 1,
                    'tags' => null,
                    'images' => ['not_an_image'],
                ],
                false
            ],
        ];
    }

    /**
     * authorizeメソッドのテスト
     *
     * @return void
     */
    public function test_authorize_method_returns_true(): void
    {
        $request = new PostStoreRequest();
        $this->assertTrue($request->authorize());
    }
}
