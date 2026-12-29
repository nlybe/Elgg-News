<?php
/**
 * Elgg News plugin
 * @package elgg-news
 */

use ElggNews\NewsOptions;

$entity_guid = (int) get_input("guid");
$entity = get_entity($entity_guid);

if (!$entity instanceof \ElggNews) {
    return elgg_error_response(elgg_echo('InvalidParameterException:NoEntityFound'));
}

// group news is handled by those who can edit the group, site news according to settings
$container = $entity->getContainerEntity();
$allowed = ($container instanceof \ElggGroup) ? $container->canEdit() : NewsOptions::canSetFeaturedNews();
if (!$allowed) {
    return elgg_error_response(elgg_echo('elggnews:add:noaccessforpost'));
}

return elgg_call(ELGG_IGNORE_ACCESS, function() use ($entity) {
    if ($entity->isFeatured()) {
        $entity->featured = NewsOptions::NEWS_NO;
    }
    else {
        $entity->featured = NewsOptions::NEWS_YES;
    }
    
    if ($entity->save())  {
        return elgg_ok_response('', elgg_echo('elggnews:save:success'), REFERRER);
    }
    else {
        return elgg_error_response(elgg_echo('elggnews:save:failed'));
    }
});
