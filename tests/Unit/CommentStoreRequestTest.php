<?php

namespace Tests\Unit;

use App\Http\Requests\CommentStoreRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class CommentStoreRequestTest extends TestCase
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
        $request = new CommentStoreRequest();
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
                    'body' => 'Test Comment Body',
                ],
                true
            ],
            '本文が空' => [
                [
                    'body' => '',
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
        $request = new CommentStoreRequest();
        $this->assertTrue($request->authorize());
    }
}
