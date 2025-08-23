<?php

namespace Tests\Unit;

use App\Http\Requests\PostUpdateRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class PostUpdateRequestTest extends TestCase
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
        $request = new PostUpdateRequest();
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
                    'title' => 'Updated Title',
                    'body' => 'Updated Body',
                    'status' => 0,
                    'tags' => 'tag1',
                    'images' => [],
                    'existing_image_ids' => [],
                ],
                true
            ],
            'タイトルが空' => [
                [
                    'title' => '',
                    'body' => 'Updated Body',
                    'status' => 0,
                    'tags' => [],
                    'image' => null,
                ],
                false
            ],
            '本文が空' => [
                [
                    'title' => 'Updated Title',
                    'body' => '',
                    'status' => 0,
                    'tags' => [],
                    'image' => null,
                ],
                false
            ],
            'ステータスが不正' => [
                [
                    'title' => 'Updated Title',
                    'body' => 'Updated Body',
                    'status' => 99,
                    'tags' => [],
                    'image' => null,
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
        $request = new PostUpdateRequest();
        $this->assertTrue($request->authorize());
    }
}
