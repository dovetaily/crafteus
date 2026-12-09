<?php

namespace Crafteus\Support;

use Crafteus\Support\Rule;
use Crafteus\Support\Traits\Errors;

class CompliantArray
{

	use Errors;

	public array $rules = [];

	/**
	 * @var array<string,\Crafteus\Support\Rule>
	 */
	private array $rulesInstances = [];

	public array|\Closure $default_data;

	public array $data;

	/**
	 * [Description for __construct]
	 *
	 * @param array $rules
	 * @param array $data
	 * @param array|callable $default_data
	 *
	 */
	public function __construct(array $rules, array $data, array|callable|\Closure $default_data = [])
	{
		$this->rules = $rules;
		$this->data = $data;
		$this->default_data = $default_data;
	}

	public function check(?string $prefix = null, ?array $message = [])
	{

		$data = $this->getData();

		foreach ($this->rules as $key => $value) {

			$more_compliant = null;

			if (isset($value['data'])) {
				$more_compliant = $value['data'];
				unset($value['data']);
			}

			$more_keys_compliant = null;

			if (isset($value['keys'])) {
				$more_keys_compliant = $value['keys'];
				unset($value['keys']);
			}

			$rule = $this->rulesInstances[$key]
				?? new Rule(...['name' => $key, ...$value, 'message' => $message ?? []]);

			if (!array_key_exists($key, $this->rulesInstances))
				$this->rulesInstances[$key] = $rule;

			$data_exist = array_key_exists($key, $data);

			$current_data = array_key_exists($key, $data) ? $data[$key] : null;

			$rule->check($current_data, $data_exist, null, $key);

			$key_error = ($prefix !== null ? $prefix . '.' : '') . $key;

			if ($rule->errorExists()) {
				$this->addError($rule->getErrors(), $key_error);
				// $this->errors[$key_error] = $rule->errors;
			}

			if (is_array($more_compliant) && !empty($more_compliant)) {

				$compliant = (new CompliantArray(
					rules: $more_compliant,
					data: $current_data ?? []
				))->check($key_error);

				$this->setErrors(array_merge($this->errors, $compliant->errors));
				// $this->errors = array_merge($this->errors, $compliant->errors);

			}
			if (is_array($current_data) && is_array($more_keys_compliant) && !empty($more_keys_compliant)) {
				foreach ($current_data as $key_ => $data) {

					$compliant = (new CompliantArray(
						rules: $more_keys_compliant,
						data: is_array($data) ? $data : []
					))->check($key_error . '.' . (is_string($data) ? $data . '[is not array]' : $key_));

					$this->setErrors(array_merge($this->errors, $compliant->errors));
				}
			}
		}
		return $this;
	}

	public function getData(): array
	{
		$default_data = $this->default_data;

		if (is_callable($default_data)) {
			$result = $default_data(...['data' => $this->data]);

			if (is_array($result))
				$default_data = $result;
			else $default_data = [];
		}

		return array_merge($default_data, $this->data);
	}

	/**
	 * Retrieves and clears all accumulated errors for this rule.
	 *
	 * @return array<string|\Stringable>
	 */
	public function flushErrors(): array
	{
		$errors = $this->getErrors();

		if (count($this->rulesInstances) > 0) {
			array_map(
				fn($rule) => $rule->flushErrors(),
				$this->rulesInstances
			);
		}

		$this->setErrors([]);

		return $errors;
	}
}
