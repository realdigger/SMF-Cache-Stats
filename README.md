[![GitHub release](https://img.shields.io/github/v/release/realdigger/SMF-Cache-Stats)](https://github.com/realdigger/SMF-Cache-Stats/releases)
[![Downloads](https://img.shields.io/github/downloads/realdigger/SMF-Cache-Stats/total)](https://github.com/realdigger/SMF-Cache-Stats/releases)
[![SMF 2.0](https://img.shields.io/badge/SMF-2.0-blue)](https://www.simplemachines.org)
[![SMF 2.1](https://img.shields.io/badge/SMF-2.1-blue)](https://www.simplemachines.org)
[![Hooks only](https://img.shields.io/badge/hooks_only-yes-blue)](https://github.com/realdigger/SMF-Cache-Stats)
[![License](https://img.shields.io/github/license/realdigger/SMF-Cache-Stats)](LICENSE)

# Cache Stats for SMF

* **Package:** Cache Stats
* **Author:** digger ([GitHub](https://github.com/realdigger/SMF-Cache-Stats))
* **License:** [MIT](LICENSE)
* **Compatible with:** SMF 2.0.x and 2.1.x
* **Languages:** English, Russian
* **Core edits:** none, integration hooks only
* **Current package version:** 1.0.3

Shows available cache statistics to forum administrators on the caching settings page.

## Installation

Download the release archive (TAR.GZ or ZIP) from [Releases](https://github.com/realdigger/SMF-Cache-Stats/releases) and install it through Administration → Package Manager.
Open Administration → Configuration → Server Settings → Caching. No separate mod settings are required.
To update an older package, uninstall it through Package Manager, then install the new package. Forum cache settings are preserved. The 1.0.3 uninstaller removes the mod's hooks and installed files; forum data and additional translations remain intact. Back up additional translations before uninstalling an older version.

## Description

Adds snapshots of the available caching engine and OPcache statistics above the standard caching settings. The mod does not alter SMF core files, reset counters or change the cache configuration. Memory values are in MiB (1,048,576 bytes), and multiple servers appear on separate lines.

## Compatibility

* SMF 2.0.x: PHP 5.4 or later. Statistics are implemented for APC user cache and configured Memcache servers.
* SMF 2.1.x: PHP 7.1 or later. Statistics are implemented for the active APCu, Memcache or Memcached engine.
* OPcache statistics are shown separately on either branch when its API is available and enabled.
* The corresponding PHP extension and a working backend are required only for its statistics. No additional libraries are required.
* PHP must also be supported by the installed SMF version. The mod's minimum syntax version does not guarantee that an old SMF release works on a newer PHP version.
* File cache, Redis and legacy engines without an implemented statistics reader do not show a statistics panel. Unsupported or unavailable APIs are skipped; the standard caching settings remain usable.

## Security / Privacy

Only administrators with `admin_forum` permission can collect and view these statistics. Counters may cover the entire backend shared with other sites; they are not forum-specific. Multi-server output includes configured server addresses. The mod does not display cached contents or script paths and does not store statistics or history.

## Verification

Version 1.0.3 passed installation, removal and reinstallation on SMF 2.0 and 2.0.19 (PHP 5.4.45), and SMF 2.1.0 and 2.1.8 (PHP 7.4.33). Tests included APC on SMF 2.0, APCu and Memcached on SMF 2.1, and OPcache and Memcache on both branches. On Windows-1251 forums, SMF 2.0 may hide the Russian installation instructions if PHP uses UTF-8 as its default charset.

## Установка

Скачайте архив актуального релиза (TAR.GZ или ZIP) со [страницы Releases](https://github.com/realdigger/SMF-Cache-Stats/releases) и установите через «Администрирование → Менеджер пакетов».
Откройте «Администрирование → Конфигурация → Настройки сервера → Кеширование». Отдельных настроек мода нет.
Для обновления удалите старый пакет через менеджер пакетов, затем установите новый. Настройки кеширования форума сохраняются. Удаление версии 1.0.3 убирает хуки и установленные файлы мода; данные форума и дополнительные переводы сохраняются. Перед удалением старой версии сохраните дополнительные переводы.

## Описание

Мод выводит снимок доступной статистики механизма кеширования и OPcache над стандартными настройками кеширования. Исходники SMF не изменяются, счётчики не сбрасываются, конфигурация кеша не меняется. Объём памяти указан в MiB (1 048 576 байт); показатели нескольких серверов разделены строками.

## Совместимость

* SMF 2.0.x: PHP 5.4 или новее. Реализован сбор статистики пользовательского кеша APC и настроенных серверов Memcache.
* SMF 2.1.x: PHP 7.1 или новее. Реализован сбор статистики активного механизма APCu, Memcache или Memcached.
* В обеих ветках отдельно отображается статистика OPcache, если его API доступен и включён.
* Соответствующее расширение PHP и работающий механизм кеширования нужны только для его статистики. Дополнительные библиотеки не требуются.
* Версия PHP должна поддерживаться и установленной версией SMF. Минимальная версия синтаксиса мода не гарантирует работу старого выпуска SMF на новом PHP.
* Файловый кеш, Redis и устаревшие механизмы без реализованного сборщика не выводят панель статистики. Недоступные API пропускаются; стандартные настройки кеширования продолжают работать.

## Безопасность и приватность

Собирать и видеть статистику могут только администраторы с правом `admin_forum`. Счётчики могут охватывать весь механизм кеширования, общий с другими сайтами; это не показатели отдельного форума. При нескольких серверах выводятся их настроенные адреса. Мод не показывает содержимое кеша или пути скриптов и не сохраняет статистику либо её историю.

## Проверка

Версия 1.0.3 прошла установку, удаление и повторную установку на SMF 2.0 и 2.0.19 (PHP 5.4.45), а также SMF 2.1.0 и 2.1.8 (PHP 7.4.33). На SMF 2.0 проверен APC, на SMF 2.1 проверены APCu и Memcached, на обеих ветках проверены OPcache и Memcache. Если форум использует Windows-1251, а PHP по умолчанию использует UTF-8, SMF 2.0 может скрыть русское описание при установке.

## License / Лицензия

[MIT](LICENSE). Full license text / полный текст лицензии — в файле LICENSE.
