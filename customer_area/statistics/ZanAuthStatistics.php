<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\statistics;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_enum\GraphRange;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanAuth\customer_area\statistics\_dto\StatisticPointsAnswer;
use ZanHosting\ZanAuth\customer_area\statistics\_dto\StatisticsAnswer;
use ZanHosting\ZanAuth\customer_area\statistics\_enum\StatisticName;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function http_build_query;

/**
 * Every call of ZanAuth's API about one solar system's statistics. For what an app usually needs, take
 * ZanAuthCustomerArea.
 */
final readonly class ZanAuthStatistics extends SolarSystemCalls
{
    /**
     * Get a statistic's points
     * Returns the points for one of your statistics over the chosen range. Points are hourly for the last
     * 24 whole hours, daily for the last 7 or 30 whole days, or weekly for the last 52 whole weeks,
     * followed by one point for the hour, day or week in progress. Times are in UTC, and a point whose
     * value is not final yet is marked open. A statistic broken down by a dimension, such as sign-ins by
     * method, returns one line for each value that has recorded data.
     *
     * @param GraphRange|null $range The time range can be day (24 hourly points), week (7 daily points), month (30 daily points), or year (52 weekly points). These points cover whole hours, days, or weeks, and one more point follows for the hour, day, or week in progress. A statistic kept by day accepts only week, month, and year. Requesting a range the statistic does not accept returns a 422 error.
     */
    public function get(StatisticName $statistic, ?GraphRange $range = null): StatisticPointsAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::GET,
            path: "/statistics/{$statistic->value}?"
                . http_build_query(data: ['range' => $range?->value], arg_separator: '&'),
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : StatisticPointsAnswer::fromAnswer(answer: $answer);
    }

    /**
     * List your statistics
     * Returns the statistics you can read here. Each entry includes the number that identifies the
     * statistic in the URL for its points, its name and description, how its points are aggregated, the
     * dimension its points are broken down by, and the ranges it supports.
     */
    public function list(): StatisticsAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/statistics');
        return $answer instanceof CustomerAreaRefusal ? $answer : StatisticsAnswer::fromAnswer(answer: $answer);
    }
}
