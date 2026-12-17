<?php
/**
 * Parent company and Google Business Profile (17 Dec 2026, owner request).
 *
 * Million Dollar Media is owned by VMPL (Vaishali Media Productions LLC, Rajouri Garden, New Delhi).
 * The Google Business Profile belongs to VMPL and is shared by several VMPL sites, so it is linked
 * from the VMPL node (sameAs), not added to Million Dollar Media's own sameAs. MDM's address and
 * profiles stay as they are; MDM gets parentOrganization, VMPL gets subOrganization.
 *
 * @package MDM_Sections
 */

defined( 'ABSPATH' ) || exit;

function mdm_parent_org() {
	return array(
		'name'     => 'Vaishali Media Productions LLC',
		'short'    => 'VMPL',
		'locality' => 'Rajouri Garden, New Delhi',
		'gbp'      => 'https://share.google/mzNtE3dN27B7hNJGo',
	);
}

/* Schema: VMPL node, linked both ways with the Million Dollar Media organization. */
add_filter(
	'rank_math/json_ld',
	static function ( $data ) {
		if ( ! is_array( $data ) ) {
			return $data;
		}
		$p     = mdm_parent_org();
		$vmpl  = home_url( '/#vmpl' );
		$found = false;
		foreach ( $data as $k => $node ) {
			if ( ! is_array( $node ) ) {
				continue;
			}
			$t = (array) ( $node['@type'] ?? array() );
			if ( in_array( 'MarketingAgency', $t, true ) || ( $node['@id'] ?? '' ) === home_url( '/#organization' ) ) {
				$data[ $k ]['parentOrganization'] = array( '@id' => $vmpl );
				$found                            = true;
			}
		}
		if ( $found ) {
			$data['mdmParentOrg'] = array(
				'@type'           => 'Organization',
				'@id'             => $vmpl,
				'name'            => $p['name'],
				'alternateName'   => $p['short'],
				'address'         => array(
					'@type'           => 'PostalAddress',
					'addressLocality' => 'New Delhi',
					'streetAddress'   => 'Rajouri Garden',
					'addressRegion'   => 'Delhi',
					'addressCountry'  => 'IN',
				),
				'sameAs'          => array( $p['gbp'] ),
				'subOrganization' => array( '@id' => home_url( '/#organization' ) ),
			);
		}
		return $data;
	},
	131
);

/** Visible line: "A VMPL company (Vaishali Media Productions LLC, Rajouri Garden, New Delhi). View on Google". */
function mdm_parent_org_line() {
	$p = mdm_parent_org();
	return 'A ' . esc_html( $p['short'] ) . ' company (' . esc_html( $p['name'] ) . ', ' . esc_html( $p['locality'] ) . '). <a href="' . esc_url( $p['gbp'] ) . '" target="_blank" rel="noopener">View ' . esc_html( $p['short'] ) . ' on Google</a>';
}
